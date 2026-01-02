<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Models\SubscriptionInvoice;
use App\Models\User;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin($request);

        $businesses = Business::orderBy('name')->get();

        $activeBusinessId = BusinessContext::get()?->id
            ?? $request->session()->get('active_business_id')
            ?? $request->user()?->business_id;

        return view('businesses.index', [
            'businesses' => $businesses,
            'navStats' => $this->navigationStats(),
            'activeBusinessId' => $activeBusinessId,
        ]);
    }

    public function switch(Request $request, Business $business): RedirectResponse
    {
        $this->ensureAdmin($request);

        $request->session()->put('active_business_id', $business->id);

        $redirectTo = (string) $request->input('redirect_to', '/billing');
        $redirectTo = trim($redirectTo);

        if ($redirectTo === '' || ! str_starts_with($redirectTo, '/') || str_starts_with($redirectTo, '//') || str_contains($redirectTo, '://')) {
            $redirectTo = '/billing';
        }

        return redirect()->to($redirectTo);
    }

    public function show(Request $request, Business $business): View
    {
        $this->ensureAdmin($request);

        $business->loadMissing('plan');

        $businessId = (int) $business->id;

        $counts = [
            'users' => User::query()->where('business_id', $businessId)->count(),
            'residents' => Resident::query()->where('business_id', $businessId)->count(),
            'charges' => ServiceCharge::query()->where('business_id', $businessId)->count(),
            'invoices' => Invoice::query()->where('business_id', $businessId)->count(),
            'payments' => Payment::query()->where('business_id', $businessId)->count(),
            'subscription_invoices' => SubscriptionInvoice::query()->where('business_id', $businessId)->count(),
        ];

        $recentUsers = User::query()
            ->where('business_id', $businessId)
            ->latest()
            ->limit(10)
            ->get();

        $latestSubscriptionInvoice = SubscriptionInvoice::query()
            ->where('business_id', $businessId)
            ->latest()
            ->first();

        return view('businesses.show', [
            'business' => $business,
            'counts' => $counts,
            'recentUsers' => $recentUsers,
            'latestSubscriptionInvoice' => $latestSubscriptionInvoice,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function edit(Request $request, Business $business): View
    {
        $this->ensureAdmin($request);

        $plans = Plan::query()
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('price_kes')
            ->get();

        return view('businesses.edit', [
            'business' => $business,
            'plans' => $plans,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, Business $business): RedirectResponse
    {
        $this->ensureAdmin($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('businesses', 'slug')->ignore($business->id)],
            'subdomain' => ['nullable', 'string', 'max:80', Rule::unique('businesses', 'subdomain')->ignore($business->id)],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(['trial', 'active', 'suspended'])],
            'trial_ends_at' => ['nullable', 'date'],
            'plan_id' => ['nullable', Rule::exists('plans', 'id')],
        ]);

        $business->update($data);

        return redirect()
            ->route('businesses.show', $business)
            ->with('status', 'Business updated.');
    }

    public function activate(Request $request, Business $business): RedirectResponse
    {
        $this->ensureAdmin($request);

        $planId = $business->plan_id;
        if (! $planId) {
            $planId = Plan::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('price_kes')
                ->value('id');
        }

        $business->update([
            'status' => 'active',
            'trial_ends_at' => null,
            'plan_id' => $planId,
        ]);

        return redirect()
            ->route('businesses.show', $business)
            ->with('status', 'Business activated.');
    }

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user?->role === 'admin' && empty($user->business_id), 403);
    }
}
