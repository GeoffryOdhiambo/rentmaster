<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Plan;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TrialController extends Controller
{
    /**
     * Handle free trial submissions.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'admin_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        [$user, $business] = DB::transaction(function () use ($data) {
            $slug = $this->generateUniqueSlug($data['business_name']);
            $subdomain = $this->generateUniqueSubdomain($slug);

            $business = Business::create([
                'name' => $data['business_name'],
                'slug' => $slug,
                'subdomain' => $subdomain,
                'plan_id' => Plan::query()->where('is_active', true)->orderBy('sort_order')->orderBy('price_kes')->value('id'),
                'contact_name' => $data['admin_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'status' => 'trial',
                'trial_ends_at' => now()->addDays(14),
            ]);

            $user = User::create([
                'business_id' => $business->id,
                'name' => $data['admin_name'],
                'email' => $data['email'],
                'role' => 'owner',
                'password' => Hash::make($data['password']),
            ]);

            return [$user, $business];
        });

        Auth::logout();

        $token = Str::random(64);
        $user->forceFill([
            'one_time_login_token_hash' => hash('sha256', $token),
            'one_time_login_token_expires_at' => now()->addMinutes(30),
        ])->save();

        $loginUrl = TenantContext::tenantUrl((string) ($business->subdomain ?: $business->slug), '/onboarding/welcome');
        $loginUrl .= '?token=' . urlencode($token);

        return redirect()->away($loginUrl);
    }

    protected function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'business';
        }

        $slug = $base;
        $suffix = 1;

        while (Business::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    protected function generateUniqueSubdomain(string $preferred): string
    {
        $base = Str::slug($preferred);
        if ($base === '') {
            $base = 'business';
        }

        $subdomain = $base;
        $suffix = 1;

        while (Business::where('subdomain', $subdomain)->exists()) {
            $subdomain = $base . '-' . $suffix;
            $suffix++;
        }

        return $subdomain;
    }
}
