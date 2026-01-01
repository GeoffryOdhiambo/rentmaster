<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BillingClientAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_role_can_change_plan(): void
    {
        config(['app.url' => 'http://localhost']);

        $starter = Plan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price_kes' => 1000,
            'billing_period' => 'monthly',
            'max_residential_units' => 10,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $pro = Plan::create([
            'name' => 'Pro',
            'slug' => 'pro',
            'price_kes' => 2000,
            'billing_period' => 'monthly',
            'max_residential_units' => 50,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $business = Business::create([
            'name' => 'Acme Estate',
            'slug' => 'acme-estate',
            'subdomain' => 'acme',
            'plan_id' => $starter->id,
            'contact_name' => 'Acme Admin',
            'email' => 'acme@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
        ]);

        $password = 'secret-password';
        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'client',
            'email' => 'client@example.test',
            'password' => Hash::make($password),
        ]);

        $this->actingAs($user)
            ->post('http://acme.localhost/billing/plan', [
                'plan_id' => $pro->id,
            ])
            ->assertRedirect('http://acme.localhost/billing');

        $business->refresh();
        $this->assertSame($pro->id, (int) $business->plan_id);
    }
}

