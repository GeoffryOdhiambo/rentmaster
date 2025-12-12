<?php

namespace App\Http\Controllers;

use App\Models\ServiceCharge;
use App\Support\BusinessContext;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __invoke(): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;
        $businessId = $business?->id ?? auth()->user()?->business_id;

        $serviceCharges = ServiceCharge::withoutGlobalScopes()
            ->when($businessId, fn ($query) => $query->where('business_id', $businessId))
            ->orderBy('name')
            ->get();

        return view('settings.index', [
            'serviceCharges' => $serviceCharges,
            'navStats' => $this->navigationStats(),
        ]);
    }
}
