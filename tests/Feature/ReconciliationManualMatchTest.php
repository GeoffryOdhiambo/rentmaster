<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Invoice;
use App\Models\Reconciliation;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReconciliationManualMatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_allows_manual_match_to_create_payment_and_update_invoice_balance(): void
    {
        $business = Business::create([
            'name' => 'Business A',
            'slug' => 'business-a',
            'subdomain' => 'business-a',
            'contact_name' => 'A Contact',
            'email' => 'a@example.test',
            'phone' => '0700000000',
            'status' => 'active',
            'trial_ends_at' => now()->addDays(14),
        ]);

        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'owner',
        ]);

        $resident = Resident::create([
            'business_id' => $business->id,
            'name' => 'Resident A',
            'plot_number' => 'A503',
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
            'number' => 'INV-20250101-002',
            'issue_date' => '2025-01-01',
            'due_date' => '2025-01-31',
            'total' => 1000,
            'balance' => 1000,
            'status' => 'open',
        ]);

        $row = Reconciliation::query()
            ->withoutGlobalScopes()
            ->create([
                'business_id' => $business->id,
                'source' => 'bank',
                'status' => Reconciliation::STATUS_PENDING,
                'occurred_on' => '2025-01-15',
                'amount' => 1000,
                'reference' => 'ABC123',
                'plot_number' => 'A503',
            ]);

        $this->actingAs($user)
            ->post("http://business-a.localhost/reconciliation/{$row->id}/match", [
                'resident_id' => $resident->id,
                'service_charge_id' => $charge->id,
                'invoice_id' => $invoice->id,
                'paid_on' => '2025-01-15',
                'reference' => 'ABC123',
                'method' => 'Bank',
            ])
            ->assertRedirect("http://business-a.localhost/reconciliation/{$row->id}");

        $row->refresh();
        $invoice->refresh();

        $this->assertSame(Reconciliation::STATUS_MATCHED, $row->status);
        $this->assertNotNull($row->payment_id);
        $this->assertSame('0.00', (string) $invoice->balance);
        $this->assertSame('paid', (string) $invoice->status);
    }

    public function test_it_allows_ignoring_pending_reconciliation_rows(): void
    {
        $business = Business::create([
            'name' => 'Business A',
            'slug' => 'business-a',
            'subdomain' => 'business-a',
            'contact_name' => 'A Contact',
            'email' => 'a@example.test',
            'phone' => '0700000000',
            'status' => 'active',
            'trial_ends_at' => now()->addDays(14),
        ]);

        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'owner',
        ]);

        $row = Reconciliation::query()
            ->withoutGlobalScopes()
            ->create([
                'business_id' => $business->id,
                'source' => 'bank',
                'status' => Reconciliation::STATUS_PENDING,
                'occurred_on' => '2025-01-15',
                'amount' => 1000,
            ]);

        $this->actingAs($user)
            ->post("http://business-a.localhost/reconciliation/{$row->id}/ignore")
            ->assertRedirect('http://business-a.localhost/reconciliation');

        $row->refresh();
        $this->assertSame(Reconciliation::STATUS_IGNORED, $row->status);
        $this->assertNotNull($row->processed_at);
    }
}

