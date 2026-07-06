<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\User;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public const ESTATE_TYPES = [
        'gated_community' => 'Gated Community',
        'apartment_flats' => 'Apartment / Flats',
        'housing_estate' => 'Housing Estate',
        'mixed_estate' => 'Mixed Estate',
        'commercial_compound' => 'Commercial Compound',
    ];

    public function welcome(Request $request): RedirectResponse
    {
        $business = BusinessContext::get();
        abort_unless($business, 404);

        if (Auth::check()) {
            return redirect()->route('onboarding.start');
        }

        $token = (string) $request->query('token', '');
        if ($token === '') {
            return redirect()->route('login');
        }

        $hash = hash('sha256', $token);

        $user = User::query()
            ->where('business_id', $business->id)
            ->where('one_time_login_token_hash', $hash)
            ->where('one_time_login_token_expires_at', '>=', now())
            ->first();

        if (! $user) {
            return redirect()->route('login');
        }

        $user->forceFill([
            'one_time_login_token_hash' => null,
            'one_time_login_token_expires_at' => null,
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('onboarding.start');
    }

    public function start(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        return view('onboarding.start', [
            'business' => $business,
            'estateTypes' => self::ESTATE_TYPES,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function saveBasics(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'estate_type' => ['required', Rule::in(array_keys(self::ESTATE_TYPES))],
            'location' => ['nullable', 'string', 'max:255'],
            'unit_count' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'logo' => ['nullable', 'image', 'max:4096'],
        ]);

        $updates = [
            'estate_type' => $data['estate_type'],
            'location' => $data['location'] ?? null,
            'unit_count' => $data['unit_count'] ?? null,
        ];

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('business-logos', ['disk' => 'public']);
            $updates['logo_path'] = $path;
        }

        $business->update(array_merge($updates, [
            'onboarding_completed_at' => $business->onboarding_completed_at ?? now(),
        ]));

        return redirect()
            ->route('dashboard')
            ->with('status', 'Account set up. You can now add properties, units, residents, and service charges.');
    }

    // Legacy routes kept so old in-progress sessions don't 404 — all redirect to dashboard.
    public function serviceCharge(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function saveServiceCharge(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function member(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function saveMember(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function payment(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function savePayment(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }
}
