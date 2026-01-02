<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBillingAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_admin_can_switch_workspace_and_open_billing(): void
    {
        config(['app.url' => 'http://localhost']);

        Plan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price_kes' => 1000,
            'billing_period' => 'monthly',
            'max_residential_units' => 10,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $business = Business::create([
            'name' => 'Acme Estate',
            'slug' => 'acme-estate',
            'subdomain' => null,
            'plan_id' => Plan::query()->value('id'),
            'contact_name' => 'Acme Admin',
            'email' => 'acme@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'onboarding_completed_at' => now(),
        ]);

        $admin = User::factory()->create([
            'business_id' => null,
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post('http://localhost/businesses/' . $business->id . '/switch')
            ->assertRedirect('/billing');

        $this->actingAs($admin)
            ->get('http://localhost/billing')
            ->assertOk();
    }
}

