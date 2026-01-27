<?php

namespace App\Http\Controllers;

use App\Models\ServiceCharge;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceChargeController extends Controller
{
    public function index(): View
    {
        $chargeQuery = ServiceCharge::query()->orderBy('name');
        $business = BusinessContext::get() ?? auth()->user()?->business;
        $chargeQuery->when($business, fn ($query) => $query->where('business_id', $business->id));

        return view('charges.index', [
            'charges' => $chargeQuery->get(),
            'navStats' => $this->navigationStats(),
            'frequencyOptions' => ServiceCharge::FREQUENCY_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $businessId = BusinessContext::get()?->id ?? $request->user()?->business_id;
        abort_unless($businessId, 403, 'No workspace selected.');

        $codeRules = ['nullable', 'string', 'max:100'];
        $codeRules[] = Rule::unique('service_charges', 'code')
            ->where(fn ($query) => $query->where('business_id', $businessId));

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => $codeRules,
            'amount' => ['required', 'numeric', 'min:0'],
            'next_due_date' => ['required', 'date'],
            'frequency' => ['nullable', Rule::in(array_keys(ServiceCharge::FREQUENCY_OPTIONS))],
            'description' => ['nullable', 'string'],
            'late_fee_type' => ['nullable', Rule::in(array_keys(ServiceCharge::LATE_FEE_TYPES))],
            'late_fee_value' => ['nullable', 'numeric', 'min:0'],
            'late_fee_grace_days' => ['nullable', 'integer', 'min:0'],
            'interest_rate' => ['nullable', 'numeric', 'min:0'],
            'interest_grace_days' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['code'] = $data['code'] ?: uniqid('charge_');

        ServiceCharge::create([
            'business_id' => $businessId,
            'code' => $data['code'],
            'name' => $data['name'],
            'amount' => $data['amount'],
            'next_due_date' => $data['next_due_date'],
            'frequency' => $data['frequency'],
            'description' => $data['description'] ?? null,
            'late_fee_type' => $data['late_fee_type'] ?? null,
            'late_fee_value' => $data['late_fee_value'] ?? 0,
            'late_fee_grace_days' => $data['late_fee_grace_days'] ?? 0,
            'interest_rate' => $data['interest_rate'] ?? 0,
            'interest_grace_days' => $data['interest_grace_days'] ?? 0,
        ]);

        return redirect()
            ->route('charges.index')
            ->with('status', 'New service charge added.');
    }

    public function update(Request $request, ServiceCharge $serviceCharge): RedirectResponse
    {
        $businessId = BusinessContext::get()?->id ?? $request->user()?->business_id;
        abort_unless($businessId, 403, 'No workspace selected.');
        abort_unless($serviceCharge->business_id === $businessId, 403);

        $codeRules = ['nullable', 'string', 'max:100'];
        $codeRules[] = Rule::unique('service_charges', 'code')
            ->where(fn ($query) => $query->where('business_id', $businessId))
            ->ignore($serviceCharge->id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => $codeRules,
            'amount' => ['required', 'numeric', 'min:0'],
            'next_due_date' => ['required', 'date'],
            'frequency' => ['nullable', Rule::in(array_keys(ServiceCharge::FREQUENCY_OPTIONS))],
            'description' => ['nullable', 'string'],
            'late_fee_type' => ['nullable', Rule::in(array_keys(ServiceCharge::LATE_FEE_TYPES))],
            'late_fee_value' => ['nullable', 'numeric', 'min:0'],
            'late_fee_grace_days' => ['nullable', 'integer', 'min:0'],
            'interest_rate' => ['nullable', 'numeric', 'min:0'],
            'interest_grace_days' => ['nullable', 'integer', 'min:0'],
        ]);

        $serviceCharge->update([
            'name' => $data['name'],
            'code' => $data['code'] ?: $serviceCharge->code,
            'amount' => $data['amount'],
            'next_due_date' => $data['next_due_date'],
            'frequency' => $data['frequency'],
            'description' => $data['description'] ?? null,
            'late_fee_type' => $data['late_fee_type'] ?? null,
            'late_fee_value' => $data['late_fee_value'] ?? 0,
            'late_fee_grace_days' => $data['late_fee_grace_days'] ?? 0,
            'interest_rate' => $data['interest_rate'] ?? 0,
            'interest_grace_days' => $data['interest_grace_days'] ?? 0,
        ]);

        return redirect()
            ->route('charges.index')
            ->with('status', 'Service charge updated.');
    }
}
