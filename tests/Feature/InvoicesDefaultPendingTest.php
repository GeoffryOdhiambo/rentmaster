<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Invoice;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InvoicesDefaultPendingTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoices_index_defaults_to_pending_invoices(): void
    {
        config(['app.url' => 'http://localhost']);

        $business = Business::create([
            'name' => 'Acme Estate',
            'slug' => 'acme-estate',
            'subdomain' => 'acme',
            'contact_name' => 'Acme Admin',
            'email' => 'acme@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'onboarding_completed_at' => now(),
        ]);

        $password = 'secret-password';
        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'owner',
            'email' => 'user@example.test',
            'password' => Hash::make($password),
        ]);

        $resident = Resident::create([
            'business_id' => $business->id,
            'name' => 'Resident A',
            'plot_number' => 'A1',
        ]);

        $charge = ServiceCharge::create([
            'business_id' => $business->id,
            'code' => 'CHG-A',
            'name' => 'Service Charge A',
            'amount' => 1000,
            'next_due_date' => now()->toDateString(),
            'frequency' => 'monthly',
        ]);

        $issueDate = Carbon::parse('2025-01-01');

        $pendingInvoice = Invoice::create([
            'business_id' => $business->id,
            'resident_id' => $resident->id,
            'service_charge_id' => $charge->id,
            'number' => 'INV-20250101-001',
            'issue_date' => $issueDate,
            'due_date' => $issueDate->copy()->endOfMonth(),
            'total' => 1000,
            'balance' => 1000,
            'status' => 'pending',
        ]);

        $closedInvoice = Invoice::create([
            'business_id' => $business->id,
            'resident_id' => $resident->id,
            'service_charge_id' => $charge->id,
            'number' => 'INV-20250101-002',
            'issue_date' => $issueDate,
            'due_date' => $issueDate->copy()->endOfMonth(),
            'total' => 1000,
            'balance' => 0,
            'status' => 'closed',
        ]);

        $this->actingAs($user)
            ->get('http://acme.localhost/invoices')
            ->assertOk()
            ->assertSee($pendingInvoice->number)
            ->assertDontSee($closedInvoice->number);
    }
}
