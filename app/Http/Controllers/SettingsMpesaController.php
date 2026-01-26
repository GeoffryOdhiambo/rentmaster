<?php

namespace App\Http\Controllers;

use App\Models\ServiceCharge;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingsMpesaController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $validated = $request->validate([
            'mpesa_base_url' => ['nullable', 'string', 'max:255'],
            'mpesa_paybill_number' => ['nullable', 'string', 'max:50'],
            'mpesa_short_code' => ['nullable', 'string', 'max:50'],
            'mpesa_passkey' => ['nullable', 'string', 'max:255'],
            'mpesa_consumer_key' => ['nullable', 'string', 'max:255'],
            'mpesa_consumer_secret' => ['nullable', 'string', 'max:255'],
            'mpesa_stk_callback_url' => ['nullable', 'string', 'max:255'],
            'mpesa_default_service_charge_id' => [
                'nullable',
                Rule::exists('service_charges', 'id')->where(fn ($q) => $q->where('business_id', $business->id)),
            ],
            'payment_account_format' => ['nullable', 'string', Rule::in(['bank_account_unit', 'phone_number', 'id_number', 'custom'])],
            'payment_account_number' => ['nullable', 'string', 'max:100'],
        ]);

        $updates = [
            'mpesa_base_url' => $validated['mpesa_base_url'] ?? null,
            'mpesa_paybill_number' => $validated['mpesa_paybill_number'] ?? null,
            'mpesa_short_code' => $validated['mpesa_short_code'] ?? null,
            'mpesa_passkey' => $validated['mpesa_passkey'] ?? null,
            'mpesa_consumer_key' => $validated['mpesa_consumer_key'] ?? null,
            'mpesa_consumer_secret' => $validated['mpesa_consumer_secret'] ?? null,
            'mpesa_stk_callback_url' => $validated['mpesa_stk_callback_url'] ?? null,
            'mpesa_default_service_charge_id' => $validated['mpesa_default_service_charge_id'] ?? null,
            'payment_account_format' => $validated['payment_account_format'] ?? null,
        ];

        if (array_key_exists('payment_account_number', $validated)) {
            $updates['payment_account_number'] = $validated['payment_account_number'];
        }

        $business->update($updates);

        return redirect()
            ->route('settings.index')
            ->with('status', 'M-Pesa settings updated.');
    }
}
