<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TenantSubdomainAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_user_can_only_log_in_on_their_tenant_host(): void
    {
        config(['app.url' => 'http://localhost']);

        $businessA = Business::create([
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

        $businessB = Business::create([
            'name' => 'Bravo Estate',
            'slug' => 'bravo-estate',
            'subdomain' => 'bravo',
            'contact_name' => 'Bravo Admin',
            'email' => 'bravo@example.test',
            'phone' => '0711111111',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'onboarding_completed_at' => now(),
        ]);

        $password = 'secret-password';

        $tenantUserA = User::factory()->create([
            'business_id' => $businessA->id,
            'role' => 'owner',
            'email' => 'user@example.test',
            'password' => Hash::make($password),
        ]);

        User::factory()->create([
            'business_id' => $businessB->id,
            'role' => 'owner',
            'email' => 'other@example.test',
            'password' => Hash::make($password),
        ]);

        $this->from('http://localhost/login')
            ->post('http://localhost/login', ['email' => $tenantUserA->email, 'password' => $password])
            ->assertRedirect('http://acme.localhost/login?notice=tenant&email=user%40example.test');

        $this->post('http://acme.localhost/login', ['email' => $tenantUserA->email, 'password' => $password])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($tenantUserA);
    }

    public function test_platform_admin_can_only_log_in_on_base_domain(): void
    {
        config(['app.url' => 'http://localhost']);

        $password = 'secret-password';

        Business::create([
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

        $platformAdmin = User::factory()->create([
            'business_id' => null,
            'role' => 'admin',
            'email' => 'platform@example.test',
            'password' => Hash::make($password),
        ]);

        $this->post('http://localhost/login', ['email' => $platformAdmin->email, 'password' => $password])
            ->assertRedirect('/businesses');

        $this->assertAuthenticatedAs($platformAdmin);

        $this->get('http://localhost/login')
            ->assertRedirect('/businesses');

        auth()->logout();

        $this->from('http://acme.localhost/login')
            ->post('http://acme.localhost/login', ['email' => $platformAdmin->email, 'password' => $password])
            ->assertRedirect('http://localhost/login?notice=platform&email=platform%40example.test');
    }

    public function test_platform_routes_are_not_available_on_tenant_hosts(): void
    {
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

        $platformAdmin = User::factory()->create([
            'business_id' => null,
            'role' => 'admin',
        ]);

        $this->actingAs($platformAdmin);

        $this->get('http://localhost/businesses')
            ->assertOk();

        $this->get('http://' . $business->subdomain . '.localhost/businesses')
            ->assertNotFound();
    }
}
