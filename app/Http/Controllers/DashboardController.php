<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ServiceCharge;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $collections = Payment::sum('amount');
        $arrears = Invoice::sum('balance');
        $paymentsCount = Payment::count();
        $invoiceCount = Invoice::count();
        $residentCount = Resident::count();
        $chargesCount = ServiceCharge::count();

        $occupiedUnits = Resident::whereNotNull('plot_number')
            ->where('plot_number', '!=', '')
            ->count();

        $vacantUnits = max($residentCount - $occupiedUnits, 0);
        $occupancyRate = $residentCount > 0 ? round(($occupiedUnits / $residentCount) * 100, 1) : 0;

        $stats = [
            'collections' => $collections,
            'arrears' => $arrears,
            'netFlow' => $collections - $arrears,
            'residents' => $residentCount,
            'charges' => $chargesCount,
            'invoices' => $invoiceCount,
            'payments' => $paymentsCount,
            'occupied' => $occupiedUnits,
            'vacant' => $vacantUnits,
            'occupancyRate' => $occupancyRate,
        ];

        return view('dashboard', [
            'stats' => $stats,
            'navStats' => $this->navigationStats(),
        ]);
    }
}
