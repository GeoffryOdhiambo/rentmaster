<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBusinessShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_admin_can_view_business_details_page(): void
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

        $admin = User::factory()->create([
            'business_id' => null,
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('http://localhost/businesses/' . $business->id)
            ->assertOk()
            ->assertSee('Workspace overview')
            ->assertSee($business->name);
    }
}

