<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class BusinessUserController extends Controller
{
    private const ROLE_OPTIONS = [
        'owner' => 'Owner',
        'admin' => 'Admin',
        'manager' => 'Manager',
        'accountant' => 'Accountant',
        'viewer' => 'Viewer',
    ];

    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;

        $users = User::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        return view('users.index', [
            'users' => $users,
            'roleOptions' => self::ROLE_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;

        abort_unless($business, 403, 'No workspace selected.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(self::ROLE_OPTIONS))],
            'password' => ['required', 'string', Password::defaults()],
        ]);

        User::create([
            'business_id' => $business->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('status', 'Teammate invited successfully.');
    }
}
