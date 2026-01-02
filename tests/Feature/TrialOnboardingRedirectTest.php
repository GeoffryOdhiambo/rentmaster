<?php

namespace Tests\Feature;

use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrialOnboardingRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_trial_signup_stays_on_base_domain_and_redirects_to_onboarding(): void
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

        $this->post('http://localhost/trial', [
            'business_name' => 'Acme Estate',
            'admin_name' => 'Acme Admin',
            'email' => 'admin@example.test',
            'phone' => '0700000000',
            'password' => 'secret-password',
        ])->assertRedirect('/onboarding');

        $this->assertAuthenticated();

        $this->assertDatabaseHas('businesses', [
            'name' => 'Acme Estate',
            'subdomain' => null,
        ]);
    }
}

