<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\SubscriptionInvoice;
use App\Support\Billing\SubscriptionInvoiceService;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;

        if (! $business) {
            $user = $request->user();
            $isPlatformAdmin = $user && (string) $user->role === 'admin' && empty($user->business_id);
            abort_unless($isPlatformAdmin, 403, 'No workspace selected.');

            $businesses = \App\Models\Business::query()
                ->orderBy('name')
                ->get();

            return view('billing.select-workspace', [
                'businesses' => $businesses,
                'navStats' => $this->navigationStats(),
            ]);
        }

        $business->loadMissing('plan');

        $plans = Plan::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('price_kes')
            ->get();

        $invoices = SubscriptionInvoice::query()
            ->where('business_id', $business->id)
            ->latest()
            ->limit(20)
            ->get();

        $latest = $invoices->first();

        $currentUnits = \App\Models\Resident::query()->where('business_id', $business->id)->count();

        return view('billing.index', [
            'business' => $business,
            'plans' => $plans,
            'currentUnits' => $currentUnits,
            'latestInvoice' => $latest,
            'invoices' => $invoices,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function issue(Request $request, SubscriptionInvoiceService $service): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'plan_id' => ['required', Rule::exists('plans', 'id')->where(fn ($q) => $q->where('is_active', true))],
        ]);

        $plan = Plan::findOrFail($data['plan_id']);

        $currentUnits = \App\Models\Resident::query()->where('business_id', $business->id)->count();
        if ($plan->max_residential_units !== null && $currentUnits > (int) $plan->max_residential_units) {
            return back()->withErrors([
                'plan_id' => sprintf('Cannot switch to %s: you have %d units, but the plan limit is %d.', $plan->name, $currentUnits, $plan->max_residential_units),
            ]);
        }

        $invoice = $service->issueForPlan($business, $plan);

        return redirect()
            ->route('billing.index')
            ->with('status', 'Subscription invoice issued: ' . $invoice->number);
    }

    public function changePlan(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'plan_id' => ['required', Rule::exists('plans', 'id')->where(fn ($q) => $q->where('is_active', true))],
        ]);

        $plan = Plan::findOrFail($data['plan_id']);

        $currentUnits = \App\Models\Resident::query()->where('business_id', $business->id)->count();
        if ($plan->max_residential_units !== null && $currentUnits > (int) $plan->max_residential_units) {
            return back()->withErrors([
                'plan_id' => sprintf('Cannot switch to %s: you have %d units, but the plan limit is %d.', $plan->name, $currentUnits, $plan->max_residential_units),
            ]);
        }

        $business->update([
            'plan_id' => $plan->id,
        ]);

        return redirect()
            ->route('billing.index')
            ->with('status', 'Plan updated to ' . $plan->name . '.');
    }
}
