<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Models\SubscriptionInvoice;
use App\Models\User;
use App\Support\BusinessContext;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $target = $business->subdomain ?: $business->slug;
        $targetUrl = TenantContext::tenantUrl((string) $target, '/');

        return redirect()->away($targetUrl);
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
            'tenantUrl' => TenantContext::tenantUrl((string) ($business->subdomain ?: $business->slug), '/'),
            'navStats' => $this->navigationStats(),
        ]);
    }

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user?->role === 'admin' && empty($user->business_id), 403);
    }
}
