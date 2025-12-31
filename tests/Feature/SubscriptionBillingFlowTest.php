<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\MpesaTransaction;
use App\Models\Plan;
use App\Models\Resident;
use App\Models\SubscriptionInvoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SubscriptionBillingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_trial_can_access_billing_but_not_app_pages(): void
    {
        $plan = Plan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price_kes' => 1000,
            'billing_period' => 'month',
            'max_residential_units' => 10,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $business = Business::create([
            'name' => 'Acme Estate',
            'slug' => 'acme-estate',
            'subdomain' => 'acme',
            'plan_id' => $plan->id,
            'contact_name' => 'Owner',
            'email' => 'acme@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->subDay(),
        ]);

        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'owner',
            'password' => Hash::make('secret-password'),
        ]);

        $this->actingAs($user)
            ->get('http://acme.localhost/billing')
            ->assertOk();

        $this->actingAs($user)
            ->get('http://acme.localhost/dashboard')
            ->assertStatus(402);
    }

    public function test_subscription_stk_payment_activates_business_and_updates_plan(): void
    {
        $starter = Plan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price_kes' => 1000,
            'billing_period' => 'month',
            'max_residential_units' => 10,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $pro = Plan::create([
            'name' => 'Pro',
            'slug' => 'pro',
            'price_kes' => 2000,
            'billing_period' => 'month',
            'max_residential_units' => 50,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $business = Business::create([
            'name' => 'Acme Estate',
            'slug' => 'acme-estate',
            'subdomain' => 'acme',
            'plan_id' => $starter->id,
            'contact_name' => 'Owner',
            'email' => 'acme@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->subDay(),
        ]);

        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'owner',
        ]);

        $this->actingAs($user)
            ->post('http://acme.localhost/billing/issue', [
                'plan_id' => $pro->id,
            ])
            ->assertRedirect('http://acme.localhost/billing');

        $invoice = SubscriptionInvoice::query()
            ->withoutGlobalScopes()
            ->where('business_id', $business->id)
            ->latest()
            ->firstOrFail();

        $checkoutId = 'wsCO123';

        MpesaTransaction::query()
            ->withoutGlobalScopes()
            ->create([
                'business_id' => $business->id,
                'payment_id' => null,
                'subscription_payment_id' => null,
                'trans_id' => 'SUB-STK-' . $checkoutId,
                'checkout_request_id' => $checkoutId,
                'phone' => '254700000000',
                'amount' => (float) $invoice->amount,
                'bill_reference' => $invoice->number,
                'first_name' => 'John',
                'business_short_code' => '174379',
                'transaction_type' => 'SUBSCRIPTION_STK',
                'transaction_date' => null,
                'status' => MpesaTransaction::STATUS_PENDING,
                'meta' => [
                    'subscription_invoice_id' => $invoice->id,
                    'business_id' => $business->id,
                    'plan_id' => $pro->id,
                ],
            ]);

        $this->postJson('http://localhost/mpesa/stk/callback', [
            'Body' => [
                'stkCallback' => [
                    'MerchantRequestID' => 'm1',
                    'CheckoutRequestID' => $checkoutId,
                    'ResultCode' => 0,
                    'ResultDesc' => 'The service request is processed successfully.',
                    'CallbackMetadata' => [
                        'Item' => [
                            ['Name' => 'Amount', 'Value' => (float) $invoice->amount],
                            ['Name' => 'MpesaReceiptNumber', 'Value' => 'XYZ123ABC'],
                            ['Name' => 'PhoneNumber', 'Value' => 254700000000],
                            ['Name' => 'TransactionDate', 'Value' => 20250101120000],
                        ],
                    ],
                ],
            ],
        ])->assertOk();

        $invoice->refresh();
        $business->refresh();

        $this->assertSame(SubscriptionInvoice::STATUS_PAID, $invoice->status);
        $this->assertSame('active', $business->status);
        $this->assertSame($pro->id, $business->plan_id);
    }

    public function test_plan_change_is_blocked_if_unit_limit_would_be_exceeded(): void
    {
        $small = Plan::create([
            'name' => 'Small',
            'slug' => 'small',
            'price_kes' => 500,
            'billing_period' => 'month',
            'max_residential_units' => 1,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $big = Plan::create([
            'name' => 'Big',
            'slug' => 'big',
            'price_kes' => 1000,
            'billing_period' => 'month',
            'max_residential_units' => 10,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $business = Business::create([
            'name' => 'Acme Estate',
            'slug' => 'acme-estate',
            'subdomain' => 'acme',
            'plan_id' => $big->id,
            'contact_name' => 'Owner',
            'email' => 'acme@example.test',
            'phone' => '0700000000',
            'status' => 'active',
            'trial_ends_at' => null,
        ]);

        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'owner',
        ]);

        Resident::create([
            'business_id' => $business->id,
            'name' => 'Unit 1',
            'amount' => 0,
        ]);
        Resident::create([
            'business_id' => $business->id,
            'name' => 'Unit 2',
            'amount' => 0,
        ]);

        $this->actingAs($user)
            ->from('http://acme.localhost/billing')
            ->post('http://acme.localhost/billing/plan', [
                'plan_id' => $small->id,
            ])
            ->assertRedirect('http://acme.localhost/billing')
            ->assertSessionHasErrors('plan_id');
    }
}

