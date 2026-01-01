<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBusinessEditActivateTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_admin_can_edit_a_business(): void
    {
        config(['app.url' => 'http://localhost']);

        $plan = Plan::create([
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
            'subdomain' => 'acme',
            'contact_name' => 'Acme Admin',
            'email' => 'acme@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'plan_id' => $plan->id,
        ]);

        $admin = User::factory()->create([
            'business_id' => null,
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('http://localhost/businesses/' . $business->id . '/edit')
            ->assertOk()
            ->assertSee('Workspace settings');

        $this->actingAs($admin)
            ->put('http://localhost/businesses/' . $business->id, [
                'name' => 'Acme Estate Updated',
                'slug' => 'acme-estate',
                'subdomain' => 'acme',
                'contact_name' => 'New Contact',
                'email' => 'new@example.test',
                'phone' => '0712345678',
                'status' => 'trial',
                'trial_ends_at' => now()->addDays(7)->toDateString(),
                'plan_id' => $plan->id,
            ])
            ->assertRedirect('http://localhost/businesses/' . $business->id);

        $business->refresh();
        $this->assertSame('Acme Estate Updated', $business->name);
        $this->assertSame('New Contact', $business->contact_name);
        $this->assertSame('new@example.test', $business->email);
    }

    public function test_platform_admin_can_activate_a_business(): void
    {
        config(['app.url' => 'http://localhost']);

        $plan = Plan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price_kes' => 1000,
            'billing_period' => 'monthly',
            'max_residential_units' => 10,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $business = Business::create([
            'name' => 'Trial Estate',
            'slug' => 'trial-estate',
            'subdomain' => 'trial',
            'contact_name' => 'Admin',
            'email' => 'trial@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'plan_id' => $plan->id,
        ]);

        $admin = User::factory()->create([
            'business_id' => null,
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post('http://localhost/businesses/' . $business->id . '/activate')
            ->assertRedirect('http://localhost/businesses/' . $business->id);

        $business->refresh();
        $this->assertSame('active', $business->status);
        $this->assertNull($business->trial_ends_at);
    }
}

