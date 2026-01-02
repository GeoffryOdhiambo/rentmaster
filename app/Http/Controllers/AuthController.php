<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\BusinessContext;
use App\Support\TenantContext;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user && (string) ($user->role ?? '') === 'admin' && empty($user->business_id)) {
                return redirect()->route('businesses.index');
            }

            $business = BusinessContext::get() ?? $user?->business;
            if ($business && empty($business->onboarding_completed_at)) {
                return redirect()->route('onboarding.start');
            }

            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $tenantBusiness = BusinessContext::get();
        $remember = $request->boolean('remember');

        if ($tenantBusiness) {
            $ok = Auth::attemptWhen($credentials, function ($user) use ($tenantBusiness) {
                return (int) $user->business_id === (int) $tenantBusiness->id;
            }, $remember);
        } else {
            $ok = Auth::attemptWhen($credentials, function ($user) {
                if ((string) ($user->role ?? '') === 'admin' && empty($user->business_id)) {
                    return true;
                }

                if (empty($user->business_id)) {
                    return false;
                }

                $business = $user->business;
                return $business && empty($business->subdomain);
            }, $remember);
        }

        if ($ok) {
            $request->session()->regenerate();

            $authenticated = $request->user();
            $businessForRedirect = $tenantBusiness ?: ($authenticated?->business);

            $default = ($tenantBusiness || ($authenticated && ! empty($authenticated->business_id)))
                ? (($businessForRedirect && empty($businessForRedirect->onboarding_completed_at)) ? route('onboarding.start') : route('dashboard'))
                : route('businesses.index');

            return redirect()->intended($default);
        }

        $user = User::query()->where('email', $credentials['email'])->first();
        if ($user && Hash::check($credentials['password'], (string) $user->password)) {
            if ($tenantBusiness) {
                if ((string) ($user->role ?? '') === 'admin' && empty($user->business_id)) {
                    $url = TenantContext::baseUrl('/login') . '?notice=platform&email=' . urlencode($credentials['email']);
                    return redirect()->to($url);
                }

                if (! empty($user->business_id) && (int) $user->business_id !== (int) $tenantBusiness->id) {
                    $business = $user->business;
                    if ($business?->subdomain) {
                        $url = TenantContext::tenantUrl($business->subdomain, '/login') . '?notice=tenant&email=' . urlencode($credentials['email']);
                        return redirect()->to($url);
                    }
                }
            } else {
                if (! empty($user->business_id)) {
                    $business = $user->business;
                    if ($business?->subdomain) {
                        $url = TenantContext::tenantUrl($business->subdomain, '/login') . '?notice=tenant&email=' . urlencode($credentials['email']);
                        return redirect()->to($url);
                    }
                }
            }
        }

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
