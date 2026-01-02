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

class InvoicesResidentFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoices_index_can_be_filtered_by_resident(): void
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

        $charge = ServiceCharge::create([
            'business_id' => $business->id,
            'code' => 'CHG-A',
            'name' => 'Service Charge A',
            'amount' => 1000,
            'next_due_date' => now()->toDateString(),
            'frequency' => 'monthly',
        ]);

        $residentA = Resident::create([
            'business_id' => $business->id,
            'name' => 'Resident A',
            'plot_number' => 'A1',
        ]);

        $residentB = Resident::create([
            'business_id' => $business->id,
            'name' => 'Resident B',
            'plot_number' => 'B1',
        ]);

        $issueDate = Carbon::parse('2025-01-01');

        $invoiceA = Invoice::create([
            'business_id' => $business->id,
            'resident_id' => $residentA->id,
            'service_charge_id' => $charge->id,
            'number' => 'INV-20250101-101',
            'issue_date' => $issueDate,
            'due_date' => $issueDate->copy()->endOfMonth(),
            'total' => 1000,
            'balance' => 1000,
            'status' => 'pending',
        ]);

        $invoiceB = Invoice::create([
            'business_id' => $business->id,
            'resident_id' => $residentB->id,
            'service_charge_id' => $charge->id,
            'number' => 'INV-20250101-102',
            'issue_date' => $issueDate,
            'due_date' => $issueDate->copy()->endOfMonth(),
            'total' => 1000,
            'balance' => 1000,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->get('http://acme.localhost/invoices?resident_id=' . $residentA->id)
            ->assertOk()
            ->assertSee($invoiceA->number)
            ->assertDontSee($invoiceB->number);
    }
}
