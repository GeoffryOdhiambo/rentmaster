<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTenantRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_user_logging_in_on_base_domain_is_redirected_to_tenant_login(): void
    {
        config(['app.url' => 'http://rentalmaster.co.ke']);

        $business = Business::create([
            'name' => 'Business A',
            'slug' => 'business-a',
            'subdomain' => 'business-a',
            'contact_name' => 'A Contact',
            'email' => 'a@example.test',
            'phone' => '0700000000',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
        ]);

        User::factory()->create([
            'email' => 'tenant@example.test',
            'password' => Hash::make('secret-password'),
            'business_id' => $business->id,
            'role' => 'owner',
        ]);

        $this->post('http://rentalmaster.co.ke/login', [
            'email' => 'tenant@example.test',
            'password' => 'secret-password',
        ])->assertRedirect('http://business-a.rentalmaster.co.ke/login?notice=tenant&email=tenant%40example.test');
    }
}

