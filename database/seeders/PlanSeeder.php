<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Seed the default pricing plans.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'price_kes' => 5000,
                'max_residential_units' => 100,
                'sort_order' => 1,
            ],
            [
                'name' => 'Standard',
                'slug' => 'standard',
                'price_kes' => 10000,
                'max_residential_units' => 500,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'price_kes' => 20000,
                'max_residential_units' => null,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug']],
                [
                    'name' => $plan['name'],
                    'price_kes' => $plan['price_kes'],
                    'billing_period' => 'month',
                    'max_residential_units' => $plan['max_residential_units'],
                    'is_active' => true,
                    'sort_order' => $plan['sort_order'],
                ],
            );
        }
    }
}
