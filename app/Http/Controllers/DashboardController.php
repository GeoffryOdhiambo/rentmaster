<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Support\BusinessContext;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $business = BusinessContext::get();

        if (! $business) {
            return redirect()->route('businesses.index');
        }

        $paymentQuery = Payment::query();
        $invoiceQuery = Invoice::query();
        $residentQuery = Resident::query();
        $chargeQuery = ServiceCharge::query();

        $paymentQuery->where('business_id', $business->id);
        $invoiceQuery->where('business_id', $business->id);
        $residentQuery->where('business_id', $business->id);
        $chargeQuery->where('business_id', $business->id);

        $collections = $paymentQuery->sum('amount');
        $arrears = (clone $invoiceQuery)->where('balance', '>', 0)->sum('balance');
        $paymentsCount = $paymentQuery->count();
        $invoiceCount = $invoiceQuery->count();
        $residentCount = $residentQuery->count();
        $chargesCount = $chargeQuery->count();

        $occupiedUnits = (clone $residentQuery)
            ->whereNotNull('plot_number')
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
