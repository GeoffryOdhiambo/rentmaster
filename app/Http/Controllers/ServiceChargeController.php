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
        $definitions = config('service-charges.defaults', []);
        $chargeQuery = ServiceCharge::query()->orderBy('name');
        if ($business = BusinessContext::get()) {
            $chargeQuery->where('business_id', $business->id);
        }
        $charges = $chargeQuery->get();
        $defaultCharges = $charges
            ->whereIn('code', array_keys($definitions))
            ->keyBy('code');

        return view('charges.index', [
            'definitions' => $definitions,
            'charges' => $charges,
            'defaultCharges' => $defaultCharges,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $definitions = config('service-charges.defaults', []);
        $rules = [];

        $businessId = BusinessContext::get()?->id;

        foreach ($definitions as $code => $definition) {
            $rules["charges.$code.name"] = ['required', 'string', 'max:255'];
            $rules["charges.$code.amount"] = ['required', 'numeric', 'min:0'];
            $rules["charges.$code.frequency"] = ['nullable', 'string', 'max:100'];
            $rules["charges.$code.description"] = ['nullable', 'string'];
        }

        $validated = $request->validate($rules);

        foreach ($definitions as $code => $definition) {
            $payload = $validated['charges'][$code] ?? [];

            ServiceCharge::updateOrCreate(
                [
                    'code' => $code,
                    'business_id' => $businessId,
                ],
                [
                    'name' => $payload['name'] ?? $definition['label'],
                    'amount' => $payload['amount'] ?? ($definition['amount'] ?? 0),
                    'frequency' => $payload['frequency'] ?? ($definition['frequency'] ?? 'One-time'),
                    'description' => $payload['description'] ?? null,
                ]
            );
        }

        return redirect()
            ->route('charges.index')
            ->with('status', 'Service charges updated.');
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
            'frequency' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $data['code'] = $data['code'] ?: uniqid('charge_');

        ServiceCharge::create([
            'code' => $data['code'],
            'name' => $data['name'],
            'amount' => $data['amount'],
            'frequency' => $data['frequency'] ?: null,
            'description' => $data['description'] ?? null,
        ]);

        return redirect()
            ->route('charges.index')
            ->with('status', 'New service charge added.');
    }
}
