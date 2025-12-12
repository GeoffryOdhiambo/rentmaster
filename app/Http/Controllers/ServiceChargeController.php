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
    public const FREQUENCY_OPTIONS = [
        'one_time' => 'One-time',
        'weekly' => 'Weekly',
        'biweekly' => 'Every 2 weeks',
        'monthly' => 'Monthly',
        'quarterly' => 'Quarterly',
        'biannually' => 'Bi-annually',
        'annually' => 'Annually',
        'custom_schedule' => 'Custom schedule',
    ];

    public function index(): View
    {
        $chargeQuery = ServiceCharge::query()->orderBy('name');
        if ($business = BusinessContext::get()) {
            $chargeQuery->where('business_id', $business->id);
        }

        return view('charges.index', [
            'charges' => $chargeQuery->get(),
            'navStats' => $this->navigationStats(),
            'frequencyOptions' => self::FREQUENCY_OPTIONS,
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
            'frequency' => ['nullable', Rule::in(array_keys(self::FREQUENCY_OPTIONS))],
            'description' => ['nullable', 'string'],
        ]);

        $data['code'] = $data['code'] ?: uniqid('charge_');
        $frequencyLabel = $data['frequency'] ? self::FREQUENCY_OPTIONS[$data['frequency']] ?? null : null;

        ServiceCharge::create([
            'business_id' => $businessId,
            'code' => $data['code'],
            'name' => $data['name'],
            'amount' => $data['amount'],
            'frequency' => $frequencyLabel,
            'description' => $data['description'] ?? null,
        ]);

        return redirect()
            ->route('charges.index')
            ->with('status', 'New service charge added.');
    }
}
