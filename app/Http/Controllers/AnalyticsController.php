<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PropertyUnit;
use App\Models\Resident;
use App\Models\EstateProperty;
use App\Support\BusinessContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $bid = $business->id;

        // Last 12 months labels
        $months = collect(range(11, 0))->map(fn ($i) => now()->subMonths($i)->format('Y-m'));
        $monthLabels = $months->map(fn ($m) => Carbon::createFromFormat('Y-m', $m)->format('M Y'));

        // Payments per month (last 12)
        $paymentsRaw = Payment::selectRaw('DATE_FORMAT(paid_on, "%Y-%m") as month, SUM(amount) as total')
            ->where('business_id', $bid)
            ->where('paid_on', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->pluck('total', 'month');

        // Invoices per month (last 12)
        $invoicesRaw = Invoice::selectRaw('DATE_FORMAT(issue_date, "%Y-%m") as month, SUM(total) as billed, SUM(balance) as outstanding')
            ->where('business_id', $bid)
            ->where('issue_date', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $paymentsData  = $months->map(fn ($m) => (float) ($paymentsRaw[$m] ?? 0));
        $billedData    = $months->map(fn ($m) => (float) ($invoicesRaw[$m]->billed ?? 0));
        $outstandingData = $months->map(fn ($m) => (float) ($invoicesRaw[$m]->outstanding ?? 0));

        // Unit occupancy breakdown
        $unitCounts = PropertyUnit::selectRaw('occupancy_status, COUNT(*) as count')
            ->where('business_id', $bid)
            ->groupBy('occupancy_status')
            ->pluck('count', 'occupancy_status');

        $occupancy = [
            'occupied'    => (int) ($unitCounts['occupied']    ?? 0),
            'vacant'      => (int) ($unitCounts['vacant']      ?? 0),
            'reserved'    => (int) ($unitCounts['reserved']    ?? 0),
            'maintenance' => (int) ($unitCounts['maintenance'] ?? 0),
        ];

        // Residents by category
        $residentsByCategory = Resident::selectRaw('resident_category_id, COUNT(*) as count')
            ->where('business_id', $bid)
            ->with('category:id,name')
            ->groupBy('resident_category_id')
            ->get()
            ->map(fn ($r) => [
                'label' => $r->category?->name ?? 'Uncategorized',
                'count' => (int) $r->count,
            ]);

        // Units per property (top 8)
        $unitsPerProperty = EstateProperty::withCount([
                'units',
                'units as occupied_count' => fn ($q) => $q->where('occupancy_status', 'occupied'),
                'units as vacant_count'   => fn ($q) => $q->where('occupancy_status', 'vacant'),
            ])
            ->where('business_id', $bid)
            ->orderByDesc('units_count')
            ->limit(8)
            ->get();

        $propertiesChartData = $unitsPerProperty->map(fn ($p) => [
            'name'     => $p->name,
            'total'    => $p->units_count,
            'occupied' => $p->occupied_count,
            'vacant'   => $p->vacant_count,
        ])->values();

        // KPI summary cards
        $totalCollected  = Payment::where('business_id', $bid)->sum('amount');
        $totalOutstanding = Invoice::where('business_id', $bid)->where('balance', '>', 0)->sum('balance');
        $totalResidents  = Resident::where('business_id', $bid)->count();
        $totalUnits      = PropertyUnit::where('business_id', $bid)->count();
        $occupancyRate   = $totalUnits > 0 ? round(($occupancy['occupied'] / $totalUnits) * 100, 1) : 0;

        return view('analytics.index', [
            'monthLabels'        => $monthLabels->values(),
            'paymentsData'       => $paymentsData->values(),
            'billedData'         => $billedData->values(),
            'outstandingData'    => $outstandingData->values(),
            'occupancy'          => $occupancy,
            'residentsByCategory'=> $residentsByCategory,
            'unitsPerProperty'    => $unitsPerProperty,
            'propertiesChartData' => $propertiesChartData,
            'kpi' => [
                'collected'    => $totalCollected,
                'outstanding'  => $totalOutstanding,
                'residents'    => $totalResidents,
                'units'        => $totalUnits,
                'occupancyRate'=> $occupancyRate,
            ],
            'navStats' => $this->navigationStats(),
        ]);
    }
}
