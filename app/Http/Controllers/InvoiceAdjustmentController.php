<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceAdjustment;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoiceAdjustmentController extends Controller
{
    public function store(Request $request, Invoice $invoice): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');
        abort_unless((int) $invoice->business_id === (int) $businessId, 403);

        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(InvoiceAdjustment::TYPES))],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'applied_on' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:500'],
            'service_charge_id' => [
                'nullable',
                Rule::exists('service_charges', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
            'redirect_to' => ['nullable', 'string', 'max:2048'],
        ]);

        $serviceChargeId = $data['service_charge_id'] ?? $invoice->service_charge_id;
        if (! $serviceChargeId) {
            $invoice->loadMissing('items');
            $serviceChargeId = $invoice->items->firstWhere('service_charge_id')?->service_charge_id;
        }

        $amount = InvoiceAdjustment::normalizeAmount($data['type'], (float) $data['amount']);

        InvoiceAdjustment::create([
            'business_id' => $businessId,
            'invoice_id' => $invoice->id,
            'service_charge_id' => $serviceChargeId,
            'created_by_user_id' => $request->user()?->id,
            'type' => $data['type'],
            'amount' => $amount,
            'source' => 'manual',
            'applied_on' => $data['applied_on'] ?? now()->toDateString(),
            'description' => $data['description'] ?? null,
        ]);

        $invoice->syncTotals();

        $redirectTo = $data['redirect_to'] ?? null;
        if (is_string($redirectTo) && $redirectTo !== '') {
            $requestHost = $request->getHost();
            $redirectHost = parse_url($redirectTo, PHP_URL_HOST);

            if ($redirectHost === null && str_starts_with($redirectTo, '/')) {
                return redirect($redirectTo)->with('status', 'Adjustment added.');
            }

            if ($redirectHost !== null && $requestHost !== '' && strcasecmp($redirectHost, $requestHost) === 0) {
                return redirect()->to($redirectTo)->with('status', 'Adjustment added.');
            }
        }

        return redirect()->route('invoices.show', $invoice)->with('status', 'Adjustment added.');
    }

    public function destroy(Request $request, Invoice $invoice, InvoiceAdjustment $adjustment): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');
        abort_unless((int) $invoice->business_id === (int) $businessId, 403);
        abort_unless((int) $adjustment->invoice_id === (int) $invoice->id, 404);

        if ($adjustment->source !== 'manual') {
            return back()->withErrors(['adjustment' => 'Automated adjustments cannot be deleted.']);
        }

        $adjustment->delete();
        $invoice->syncTotals();

        return redirect()->route('invoices.show', $invoice)->with('status', 'Adjustment removed.');
    }
}
