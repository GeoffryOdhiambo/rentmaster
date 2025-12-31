<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\BusinessContext;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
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
                return (string) ($user->role ?? '') === 'admin' && empty($user->business_id);
            }, $remember);
        }

        if ($ok) {
            $request->session()->regenerate();

            $default = $tenantBusiness ? route('dashboard') : route('businesses.index');

            return redirect()->intended($default);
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
