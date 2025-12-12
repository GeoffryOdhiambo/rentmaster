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

        $serviceCharges = ServiceCharge::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        return view('settings.index', [
            'serviceCharges' => $serviceCharges,
            'navStats' => $this->navigationStats(),
        ]);
    }
}
