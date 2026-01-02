<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReconciliationClientAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_role_can_access_reconciliation_page(): void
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

        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'client',
        ]);

        $this->actingAs($user)
            ->get('http://acme.localhost/reconciliation')
            ->assertOk();
    }
}
