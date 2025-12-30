<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Resident;
use Illuminate\Database\Seeder;

class ResidentSeeder extends Seeder
{
    /**
     * Seed a starter list of residents for demo/local environments.
     *
     * This seeder is intentionally non-destructive: it will not truncate or
     * overwrite existing residents because other tables (e.g. invoices) may
     * reference them via foreign keys.
     */
    public function run(): void
    {
        $businessId = Business::query()->value('id');

        if (! $businessId) {
            return;
        }

        if (Resident::query()->where('business_id', $businessId)->exists()) {
            return;
        }

        $residents = [
            [
                'name' => 'Agnes Kinga & Robert Macharia Kinga',
                'amount' => 1000,
                'plot_number' => 'C04&D20',
                'mobile_number' => '0725504838',
                'email' => 'agnesw.kinga@gmail.com',
                'receipt_number' => '1',
            ],
            [
                'name' => 'Agnes Mbugua',
                'amount' => 1000,
                'plot_number' => 'B245',
                'mobile_number' => '0721419614',
                'email' => 'wambuimbugu@gmail.com',
                'receipt_number' => '2',
            ],
            [
                'name' => 'Anastacia Kanyarati',
                'amount' => 1000,
                'plot_number' => 'C05',
                'mobile_number' => '0721296409 / 0790999255',
                'email' => 'anastaciakanya@gmail.com',
                'receipt_number' => '4',
            ],
            [
                'name' => 'Andrew Gichana Atina & Sylvia Muruga',
                'amount' => 1000,
                'plot_number' => 'EP04',
                'mobile_number' => '0721681209 / 0728360100',
                'email' => 'andrewatina@gmail.com',
                'receipt_number' => '131',
            ],
            [
                'name' => 'Andrew Gikandi',
                'amount' => 1000,
                'plot_number' => 'CP36',
                'mobile_number' => '0708229240',
                'email' => 'agikandi@hotmail.com',
                'receipt_number' => '5',
            ],
            [
                'name' => 'Andrew Osebe',
                'amount' => 1000,
                'plot_number' => 'M04',
                'mobile_number' => '0721833253',
                'email' => null,
                'receipt_number' => '6',
            ],
            [
                'name' => 'Angelina Epse Djampou',
                'amount' => 1030,
                'plot_number' => 'B163',
                'mobile_number' => '0712413511',
                'email' => 'adjampou@yahoo.com',
                'receipt_number' => '7',
            ],
            [
                'name' => 'Anne Gitahi',
                'amount' => 1000,
                'plot_number' => 'MS46/A605',
                'mobile_number' => '0720613647',
                'email' => 'annegitahi@gmail.com',
                'receipt_number' => '8',
            ],
            [
                'name' => 'Annet Mburu',
                'amount' => 1000,
                'plot_number' => 'G901',
                'mobile_number' => '0725904458',
                'email' => 'annetmburu@gmail.com',
                'receipt_number' => '9',
            ],
            [
                'name' => 'Antony Kaigwa',
                'amount' => 1000,
                'plot_number' => 'M37',
                'mobile_number' => '000-1-760-5662081',
                'email' => 'Aktonni@gmail.com',
                'receipt_number' => '10',
            ],
            [
                'name' => 'Antony Kamau',
                'amount' => 1000,
                'plot_number' => 'EP03',
                'mobile_number' => '0721122950',
                'email' => 'antonydengwa.k@gmail.com',
                'receipt_number' => '12',
            ],
        ];

        $residents = array_map(function ($resident) use ($businessId) {
            $resident['business_id'] = $businessId;
            return $resident;
        }, $residents);
        Resident::insert($residents);
    }
}
