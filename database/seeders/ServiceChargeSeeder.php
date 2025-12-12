<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\ServiceCharge;
use Illuminate\Database\Seeder;

class ServiceChargeSeeder extends Seeder
{
    /**
     * Seed the core service charges per business.
     */
    public function run(): void
    {
         = Business::query()->value('id');

        if (! ) {
            return;
        }

         = config('service-charges.defaults', []);

        foreach ( as  => ) {
            ServiceCharge::updateOrCreate(
                [
                    'business_id' => ,
                    'code' => ,
                ],
                [
                    'business_id' => ,
                    'name' => ['label'],
                    'amount' => ['amount'],
                    'frequency' => ['frequency'],
                    'description' => ['description'],
                ],
            );
        }
    }
}
