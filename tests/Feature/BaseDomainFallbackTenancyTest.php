<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BaseDomainFallbackTenancyTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_user_can_log_in_on_base_domain_when_business_has_no_subdomain(): void
    {
        config(['app.url' => 'http://localhost']);

        $business = Business::create([
            'name' => 'No Subdomain Estate',
            'slug' => 'no-subdomain-estate',
            'subdomain' => null,
            'contact_name' => 'Admin',
            'email' => 'admin@example.test',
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

        $this->post('http://localhost/login', ['email' => $user->email, 'password' => $password])
            ->assertRedirect('/dashboard');

        $this->get('http://localhost/dashboard')
            ->assertOk();
    }
}
