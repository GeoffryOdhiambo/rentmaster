<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\ServiceCharge;
use App\Models\User;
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

        $user = DB::transaction(function () use ($data) {
            $slug = $this->generateUniqueSlug($data['business_name']);

            $business = Business::create([
                'name' => $data['business_name'],
                'slug' => $slug,
                'contact_name' => $data['admin_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'status' => 'trial',
                'trial_ends_at' => now()->addDays(14),
            ]);

            $this->seedDefaultCharges($business);

            return User::create([
                'business_id' => $business->id,
                'name' => $data['admin_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
        });

        Auth::login($user);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Workspace created. Welcome aboard!');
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

    protected function seedDefaultCharges(Business $business): void
    {
        $definitions = config('service-charges.defaults', []);

        foreach ($definitions as $code => $definition) {
            ServiceCharge::create([
                'business_id' => $business->id,
                'code' => $code,
                'name' => $definition['label'],
                'amount' => $definition['amount'],
                'frequency' => $definition['frequency'],
                'description' => $definition['description'],
            ]);
        }
    }
}
