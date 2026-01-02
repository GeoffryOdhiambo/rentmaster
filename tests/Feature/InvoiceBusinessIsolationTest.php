<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceBusinessIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_rejects_invoices_for_residents_in_other_businesses(): void
    {
        $businessA = Business::create([
            'name' => 'Business A',
            'slug' => 'business-a',
            'subdomain' => 'business-a',
            'contact_name' => 'A Contact',
            'email' => 'a@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'onboarding_completed_at' => now(),
        ]);

        $businessB = Business::create([
            'name' => 'Business B',
            'slug' => 'business-b',
            'subdomain' => 'business-b',
            'contact_name' => 'B Contact',
            'email' => 'b@example.test',
            'phone' => '0711111111',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'onboarding_completed_at' => now(),
        ]);

        $userA = User::factory()->create([
            'business_id' => $businessA->id,
            'role' => 'owner',
        ]);

        $residentB = Resident::create([
            'business_id' => $businessB->id,
            'name' => 'Resident B',
            'amount' => 0,
        ]);

        $chargeA = ServiceCharge::create([
            'business_id' => $businessA->id,
            'code' => 'CHG-A',
            'name' => 'Service Charge A',
            'amount' => 1000,
            'next_due_date' => now()->toDateString(),
            'frequency' => 'monthly',
        ]);

        $this->actingAs($userA)
            ->post('http://business-a.localhost/invoices', [
                'resident_id' => $residentB->id,
                'issue_date' => '2025-01-01',
                'due_date' => '2025-01-31',
                'items' => [
                    [
                        'description' => 'Monthly service charge',
                        'quantity' => 1,
                        'unit_price' => 1000,
                        'service_charge_id' => $chargeA->id,
                    ],
                ],
            ])
            ->assertSessionHasErrors('resident_id');
    }

    public function test_it_rejects_invoice_items_for_service_charges_in_other_businesses(): void
    {
        $businessA = Business::create([
            'name' => 'Business A',
            'slug' => 'business-a',
            'subdomain' => 'business-a',
            'contact_name' => 'A Contact',
            'email' => 'a@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'onboarding_completed_at' => now(),
        ]);

        $businessB = Business::create([
            'name' => 'Business B',
            'slug' => 'business-b',
            'subdomain' => 'business-b',
            'contact_name' => 'B Contact',
            'email' => 'b@example2.test',
            'phone' => '0711111111',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'onboarding_completed_at' => now(),
        ]);

        $userA = User::factory()->create([
            'business_id' => $businessA->id,
            'role' => 'owner',
        ]);

        $residentA = Resident::create([
            'business_id' => $businessA->id,
            'name' => 'Resident A',
            'amount' => 0,
        ]);

        $chargeB = ServiceCharge::create([
            'business_id' => $businessB->id,
            'code' => 'CHG-B',
            'name' => 'Service Charge B',
            'amount' => 1000,
            'next_due_date' => now()->toDateString(),
            'frequency' => 'monthly',
        ]);

        $this->actingAs($userA)
            ->post('http://business-a.localhost/invoices', [
                'resident_id' => $residentA->id,
                'issue_date' => '2025-01-01',
                'due_date' => '2025-01-31',
                'items' => [
                    [
                        'description' => 'Monthly service charge',
                        'quantity' => 1,
                        'unit_price' => 1000,
                        'service_charge_id' => $chargeB->id,
                    ],
                ],
            ])
            ->assertSessionHasErrors('items.0.service_charge_id');
    }
}
