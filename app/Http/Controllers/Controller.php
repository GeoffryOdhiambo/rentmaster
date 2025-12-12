<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Support\BusinessContext;

abstract class Controller
{
    protected function navigationStats(): array
    {
        if (! BusinessContext::get()) {
            return [
                'residents' => 0,
                'charges' => 0,
                'invoices' => 0,
                'payments' => 0,
            ];
        }

        return [
            'residents' => Resident::count(),
            'charges' => ServiceCharge::count(),
            'invoices' => Invoice::count(),
            'payments' => Payment::count(),
        ];
    }
}
