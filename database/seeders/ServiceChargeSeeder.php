<?php

namespace Database\\Seeders;

use App\\Models\\Business;
use App\\Models\\ServiceCharge;
use Illuminate\\Database\\Seeder;

class ServiceChargeSeeder extends Seeder
{
    /**
     * Seed the core service charges per business.
     */
    public function run(): void
    {
         = config('service-charges.defaults', []);

        if (empty()) {
            return;
        }

        Business::query()->each(function (Business ) use (): void {
            foreach ( as  => ) {
                ServiceCharge::updateOrCreate(
                    [
                        'business_id' => ->id,
                        'code' => ,
                    ],
                    [
                        'business_id' => ->id,
                        'name' => ['label'],
                        'amount' => ['amount'],
                        'frequency' => ['frequency'],
                        'description' => ['description'],
                    ],
                );
            }
        });
    }
}
