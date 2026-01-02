<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OnboardingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_onboarding_welcome_logs_in_with_one_time_token(): void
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
        ]);

        $token = str_repeat('a', 64);
        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'owner',
            'email' => 'user@example.test',
            'password' => Hash::make('secret-password'),
            'one_time_login_token_hash' => hash('sha256', $token),
            'one_time_login_token_expires_at' => now()->addMinutes(10),
        ]);

        $this->get('http://acme.localhost/onboarding/welcome?token=' . $token)
            ->assertRedirect('/onboarding');

        $this->assertAuthenticatedAs($user);
    }

    public function test_app_routes_redirect_to_onboarding_until_completed(): void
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
            'onboarding_completed_at' => null,
        ]);

        $user = User::factory()->create([
            'business_id' => $business->id,
            'role' => 'owner',
        ]);

        $this->actingAs($user)
            ->get('http://acme.localhost/dashboard')
            ->assertRedirect('/onboarding');

        $business->update(['onboarding_completed_at' => now()]);

        $this->actingAs($user)
            ->get('http://acme.localhost/dashboard')
            ->assertOk();
    }
}

