<?php

namespace App\Http\Controllers;

use App\Models\Business;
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

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user?->role === 'admin' && empty($user->business_id), 403);
    }
}
