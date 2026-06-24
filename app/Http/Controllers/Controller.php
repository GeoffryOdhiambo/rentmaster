<?php

namespace App\Http\Controllers;

use App\Models\FinancialLedgerEntry;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\EstateProperty;
use App\Models\PropertyUnit;
use App\Models\Reconciliation;
use App\Models\Resident;
use App\Models\ResidentCategory;
use App\Models\ServiceCharge;
use App\Support\BusinessContext;

abstract class Controller
{
    protected function navigationStats(): array
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;

        $residentQuery = Resident::query();
        $chargeQuery = ServiceCharge::query();
        $categoryQuery = ResidentCategory::query();
        $invoiceQuery = Invoice::query();
        $paymentQuery = Payment::query();
        $propertyQuery = EstateProperty::query();
        $unitQuery = PropertyUnit::query();
        $ledgerQuery = FinancialLedgerEntry::query();
        $reconciliationQuery = Reconciliation::query();

        if ($business) {
            $residentQuery->where('business_id', $business->id);
            $chargeQuery->where('business_id', $business->id);
            $categoryQuery->where('business_id', $business->id);
            $invoiceQuery->where('business_id', $business->id);
            $paymentQuery->where('business_id', $business->id);
            $propertyQuery->where('business_id', $business->id);
            $unitQuery->where('business_id', $business->id);
            $ledgerQuery->where('business_id', $business->id);
            $reconciliationQuery->where('business_id', $business->id);
        }

        // Split resident counts for hybrid mode sidebar
        $tenantCount = (clone $residentQuery)
            ->whereHas('unit.property', fn ($q) => $q->where('property_type', 'block'))
            ->count();
        $estateResidentCount = (clone $residentQuery)
            ->whereHas('unit.property', fn ($q) => $q->where('property_type', 'estate'))
            ->count();

        return [
            'residents'        => $residentQuery->count(),
            'tenants'          => $tenantCount,
            'estate_residents' => $estateResidentCount,
            'charges'          => $chargeQuery->count(),
            'invoices'         => $invoiceQuery->where('balance', '>', 0)->count(),
            'payments'         => $paymentQuery->count(),
            'properties'       => $propertyQuery->count(),
            'units'            => $unitQuery->count(),
            'categories'       => $categoryQuery->count(),
            'reports'          => $ledgerQuery->count(),
            'reconciliation'   => $reconciliationQuery->where('status', Reconciliation::STATUS_PENDING)->count(),
        ];
    }
}
