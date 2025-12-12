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
        if ($business = BusinessContext::get()) {
            $chargeQuery->where('business_id', $business->id);
        }

        return view('charges.index', [
            'charges' => $chargeQuery->get(),
            'navStats' => $this->navigationStats(),
            'frequencyOptions' => ServiceCharge::FREQUENCY_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $businessId = BusinessContext::get()?->id;

        $codeRules = ['nullable', 'string', 'max:100'];
        if ($businessId) {
            $codeRules[] = Rule::unique('service_charges', 'code')
                ->where(fn ($query) => $query->where('business_id', $businessId));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => $codeRules,
            'amount' => ['required', 'numeric', 'min:0'],
            'next_due_date' => ['required', 'date'],
            'frequency' => ['nullable', Rule::in(array_keys(ServiceCharge::FREQUENCY_OPTIONS))],
            'description' => ['nullable', 'string'],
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
        ]);

        return redirect()
            ->route('charges.index')
            ->with('status', 'New service charge added.');
    }

    public function update(Request $request, ServiceCharge $serviceCharge): RedirectResponse
    {
        $businessId = BusinessContext::get()?->id;

        $codeRules = ['nullable', 'string', 'max:100'];
        if ($businessId) {
            $codeRules[] = Rule::unique('service_charges', 'code')
                ->where(fn ($query) => $query->where('business_id', $businessId))
                ->ignore($serviceCharge->id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => $codeRules,
            'amount' => ['required', 'numeric', 'min:0'],
            'next_due_date' => ['required', 'date'],
            'frequency' => ['nullable', Rule::in(array_keys(ServiceCharge::FREQUENCY_OPTIONS))],
            'description' => ['nullable', 'string'],
        ]);

        $serviceCharge->update([
            'name' => $data['name'],
            'code' => $data['code'] ?: $serviceCharge->code,
            'amount' => $data['amount'],
            'next_due_date' => $data['next_due_date'],
            'frequency' => $data['frequency'],
            'description' => $data['description'] ?? null,
        ]);

        return redirect()
            ->route('charges.index')
            ->with('status', 'Service charge updated.');
    }
}
