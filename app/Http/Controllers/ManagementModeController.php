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
            'management_mode' => ['required', 'in:rental'],
        ]);

        $business = BusinessContext::get() ?? $request->user()?->business;

        if (! $business) {
            return back()->with('status', 'Could not determine workspace.');
        }

        $business->update(['management_mode' => 'rental']);

        return back()->with('mode_status', 'Rentmaster is a rental-management workspace.');
    }
}
