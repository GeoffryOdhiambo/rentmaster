<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ServiceCharge;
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

        $business->update($updates);

        return redirect()->route('onboarding.service-charge');
    }

    public function serviceCharge(Request $request): View|RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        if (ServiceCharge::query()->where('business_id', $business->id)->exists()) {
            return redirect()->route('onboarding.member');
        }

        return view('onboarding.service-charge', [
            'business' => $business,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function saveServiceCharge(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'frequency' => ['required', Rule::in(array_keys(ServiceCharge::FREQUENCY_OPTIONS))],
            'next_due_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        $code = sprintf('SC-%d-%s', $business->id, Str::upper(Str::random(6)));

        ServiceCharge::create([
            'business_id' => $business->id,
            'code' => $code,
            'name' => $data['name'],
            'amount' => $data['amount'],
            'frequency' => $data['frequency'],
            'next_due_date' => $data['next_due_date'],
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('onboarding.member');
    }

    public function member(Request $request): View|RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        if (Resident::query()->where('business_id', $business->id)->exists()) {
            return redirect()->route('onboarding.payment');
        }

        return view('onboarding.member', [
            'business' => $business,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function saveMember(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'plot_number' => ['nullable', 'string', 'max:100'],
            'mobile_number' => ['nullable', 'string', 'max:40'],
            'alternative_phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        Resident::create([
            'business_id' => $business->id,
            'name' => $data['name'],
            'plot_number' => $data['plot_number'] ?? null,
            'mobile_number' => $data['mobile_number'] ?? null,
            'alternative_phone' => $data['alternative_phone'] ?? null,
            'email' => $data['email'] ?? null,
            'amount' => 0,
        ]);

        return redirect()->route('onboarding.payment');
    }

    public function payment(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $residents = Resident::query()
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->get();

        $charges = ServiceCharge::query()
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->get();

        return view('onboarding.payment', [
            'business' => $business,
            'residents' => $residents,
            'charges' => $charges,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function savePayment(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'resident_id' => [
                'required',
                Rule::exists('residents', 'id')->where(fn ($query) => $query->where('business_id', $business->id)),
            ],
            'service_charge_id' => [
                'required',
                Rule::exists('service_charges', 'id')->where(fn ($query) => $query->where('business_id', $business->id)),
            ],
            'amount' => ['required', 'numeric', 'min:0'],
            'paid_on' => ['nullable', 'date'],
            'reference' => ['nullable', 'string', 'max:255'],
            'method' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        Payment::create([
            'business_id' => $business->id,
            'resident_id' => (int) $data['resident_id'],
            'service_charge_id' => (int) $data['service_charge_id'],
            'amount' => (float) $data['amount'],
            'paid_on' => $data['paid_on'] ?? now()->toDateString(),
            'reference' => $data['reference'] ?? null,
            'method' => $data['method'] ?? null,
            'notes' => $data['notes'] ?? null,
            'invoice_id' => null,
        ]);

        $business->update([
            'onboarding_completed_at' => now(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Nice! You recorded your first contribution.');
    }
}
