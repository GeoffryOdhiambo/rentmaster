<?php

namespace App\Http\Controllers;

use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ManagementModeController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'management_mode' => ['required', 'in:rental,estate,hybrid'],
        ]);

        $business = BusinessContext::get() ?? $request->user()?->business;

        if (! $business) {
            return back()->with('status', 'Could not determine workspace.');
        }

        $business->update(['management_mode' => $request->management_mode]);

        $labels = [
            'rental'  => 'Rental Management',
            'estate'  => 'Estate Management',
            'hybrid'  => 'Hybrid (Full Platform)',
        ];

        return back()->with('mode_status', 'Mode switched to ' . ($labels[$request->management_mode] ?? $request->management_mode) . '. Navigation has been updated.');
    }
}
