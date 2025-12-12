<?php

namespace App\Http\Controllers;

use App\Models\ServiceCharge;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceChargeController extends Controller
{
    public function index(): View
    {
        $definitions = config('service-charges.defaults', []);

        $charges = ServiceCharge::query()
            ->whereIn('code', array_keys($definitions))
            ->get()
            ->keyBy('code');

        return view('charges.index', [
            'definitions' => $definitions,
            'charges' => $charges,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $definitions = config('service-charges.defaults', []);
        $rules = [];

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
                ['code' => $code],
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
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0'],
            'frequency' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        ServiceCharge::create([
            'code' => $data['code'] ?: uniqid('charge_'),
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
