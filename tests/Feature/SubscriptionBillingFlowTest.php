<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Plan;
use App\Models\Resident;
use App\Models\SubscriptionInvoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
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

    public function test_issuing_invoice_creates_matching_zivopay_invoice(): void
    {
        Http::fake([
            'https://zivo.test/api/zivo/zivopay/invoices' => Http::response([
                'ok' => true,
                'invoice' => [
                    'invoice_number' => 'ZV-12-260715-AB123',
                    'external_id' => 'ORDER-10045',
                    'amount' => 2000,
                    'paid_amount' => 0,
                    'balance' => 2000,
                    'status' => 'pending',
                    'public_url' => 'https://zivo.test/zchat/pay/abc123',
                ],
            ], 200),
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
            'plan_id' => $pro->id,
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

        $this->assertSame('ZV-12-260715-AB123', $invoice->zivo_invoice_number);
        $this->assertSame('https://zivo.test/zchat/pay/abc123', $invoice->zivo_public_url);
        $this->assertNotNull($invoice->zivo_external_id);

        Http::assertSent(fn ($request) => $request->url() === 'https://zivo.test/api/zivo/zivopay/invoices'
            && $request['partnerID'] === '1376'
            && $request['phone'] === '0700000000');
    }

    public function test_polling_zivopay_settles_paid_invoice_and_activates_business(): void
    {
        Http::fake([
            'https://zivo.test/api/zivo/zivopay/invoices' => Http::response([
                'ok' => true,
                'invoice' => [
                    'invoice_number' => 'ZV-12-260715-AB123',
                    'amount' => 2000,
                    'paid_amount' => 0,
                    'balance' => 2000,
                    'status' => 'pending',
                    'public_url' => 'https://zivo.test/zchat/pay/abc123',
                ],
            ], 200),
            'https://zivo.test/api/zivo/zivopay/invoices/*' => Http::response([
                'ok' => true,
                'invoice' => [
                    'invoice_number' => 'ZV-12-260715-AB123',
                    'amount' => 2000,
                    'paid_amount' => 2000,
                    'balance' => 0,
                    'status' => 'paid',
                    'public_url' => 'https://zivo.test/zchat/pay/abc123',
                ],
            ], 200),
        ]);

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

        Artisan::call('zivopay:poll-invoices');

        $invoice->refresh();
        $business->refresh();

        $this->assertSame(SubscriptionInvoice::STATUS_PAID, $invoice->status);
        $this->assertSame('0.00', (string) $invoice->balance);
        $this->assertSame('active', $business->status);
        $this->assertSame($pro->id, $business->plan_id);

        $this->assertDatabaseHas('subscription_payments', [
            'subscription_invoice_id' => $invoice->id,
            'business_id' => $business->id,
            'method' => 'ZivoPay',
        ]);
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

