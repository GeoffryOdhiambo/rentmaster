<?php

namespace App\Http\Controllers;

use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsTaxController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;

        abort_unless($business, 403);

        $data = $request->validate([
            'tax_enabled'         => 'required|boolean',
            'tax_name'            => 'nullable|string|max:60',
            'tax_rate'            => 'nullable|numeric|min:0|max:100',
            'tax_number'          => 'nullable|string|max:100',
            'currency'            => 'nullable|string|max:10',
            'invoice_footer_text' => 'nullable|string|max:500',
        ]);

        $business->update([
            'tax_enabled'         => (bool) $data['tax_enabled'],
            'tax_name'            => $data['tax_name'] ?? 'VAT',
            'tax_rate'            => $data['tax_rate'] ?? 0,
            'tax_number'          => $data['tax_number'] ?? null,
            'currency'            => $data['currency'] ?? 'KES',
            'invoice_footer_text' => $data['invoice_footer_text'] ?? null,
        ]);

        return redirect()->route('settings.index', ['#tax'])
            ->with('tax_status', 'Tax settings saved successfully.');
    }
}
