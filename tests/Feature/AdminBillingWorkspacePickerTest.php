<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBillingWorkspacePickerTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_admin_can_open_billing_and_select_workspace_when_none_selected(): void
    {
        config(['app.url' => 'http://localhost']);

        Business::create([
            'name' => 'Acme Estate',
            'slug' => 'acme-estate',
            'subdomain' => null,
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
            ->get('http://localhost/billing')
            ->assertOk()
            ->assertSee('Select workspace')
            ->assertSee('Open billing');
    }
}

