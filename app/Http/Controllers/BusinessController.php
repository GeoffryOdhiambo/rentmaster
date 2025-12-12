<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Support\BusinessContext;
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

        $request->session()->put('active_business_id', $business->id);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Switched to ' . $business->name . '.');
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->role === 'admin', 403);
    }
}
