<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the default administrator account.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD', 'password');
        $name = env('ADMIN_NAME', 'System Administrator');
        $businessName = env('ADMIN_BUSINESS_NAME', 'Demo Estate');

        $business = Business::firstOrCreate(
            ['slug' => Str::slug($businessName) ?: 'demo-estate'],
            [
                'name' => $businessName,
                'contact_name' => $name,
                'email' => $email,
                'status' => 'active',
            ],
        );

        User::updateOrCreate(
            ['email' => $email],
            [
                'business_id' => $business->id,
                'name' => $name,
                'role' => 'admin',
                'password' => Hash::make($password),
            ],
        );
    }
}
