<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Invoice;
use App\Models\MpesaTransaction;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ServiceCharge;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MpesaStkQueryCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_queries_pending_stk_and_settles_invoice_when_successful(): void
    {
        Http::fake([
            'https://example.test/oauth/v1/generate*' => Http::response(['access_token' => 'token'], 200),
            'https://example.test/mpesa/stkpushquery/v1/query' => Http::response([
                'ResultCode' => 0,
                'ResultDesc' => 'Success',
            ], 200),
        ]);

        $business = Business::create([
            'name' => 'Business A',
            'slug' => 'business-a',
            'subdomain' => 'business-a',
            'contact_name' => 'A Contact',
            'email' => 'a@example.test',
            'phone' => '0700000000',
            'status' => 'active',
            'trial_ends_at' => now()->addDays(14),
            'mpesa_base_url' => 'https://example.test',
            'mpesa_consumer_key' => 'key',
            'mpesa_consumer_secret' => 'secret',
            'mpesa_short_code' => '123456',
            'mpesa_passkey' => 'passkey',
            'mpesa_stk_callback_url' => 'https://example.test/callback',
        ]);

        $resident = Resident::create([
            'business_id' => $business->id,
            'name' => 'Resident A',
            'amount' => 0,
        ]);

        $charge = ServiceCharge::create([
            'business_id' => $business->id,
            'code' => 'CHG-A',
            'name' => 'Service Charge A',
            'amount' => 1000,
            'next_due_date' => now()->toDateString(),
            'frequency' => 'monthly',
        ]);

        $invoice = Invoice::create([
            'business_id' => $business->id,
            'resident_id' => $resident->id,
            'service_charge_id' => $charge->id,
            'number' => 'INV-20250101-001',
            'issue_date' => '2025-01-01',
            'due_date' => '2025-01-31',
            'total' => 1000,
            'balance' => 1000,
            'status' => 'pending',
        ]);

        $tx = MpesaTransaction::query()
            ->withoutGlobalScopes()
            ->create([
                'business_id' => $business->id,
                'payment_id' => null,
                'checkout_request_id' => 'ws_CO_123',
                'trans_id' => 'STK-ws_CO_123',
                'phone' => '254700000000',
                'amount' => 1000,
                'bill_reference' => $invoice->number,
                'transaction_type' => 'STK_PUSH',
                'status' => MpesaTransaction::STATUS_PENDING,
                'meta' => [
                    'invoice_id' => $invoice->id,
                    'resident_id' => $resident->id,
                    'service_charge_id' => $charge->id,
                ],
            ]);

        Artisan::call('mpesa:query-stk', [
            '--business_id' => $business->id,
            '--transaction_id' => $tx->id,
            '--limit' => 1,
        ]);

        $tx->refresh();
        $invoice->refresh();

        $this->assertSame(MpesaTransaction::STATUS_COMPLETED, $tx->status);
        $this->assertNotNull($tx->payment_id);

        $this->assertDatabaseHas('payments', [
            'id' => $tx->payment_id,
            'business_id' => $business->id,
            'invoice_id' => $invoice->id,
        ]);

        $this->assertSame('0.00', (string) $invoice->balance);
        $this->assertSame('closed', (string) $invoice->status);
        $this->assertDatabaseCount('payments', 1);
        $this->assertTrue(Payment::query()->whereKey($tx->payment_id)->exists());
    }
}
