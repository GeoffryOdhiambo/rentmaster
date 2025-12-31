<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SystemPlanController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('system.plans', [
            'plans' => Plan::query()
                ->orderBy('sort_order')
                ->orderBy('price_kes')
                ->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('plans', 'slug')],
            'price_kes' => ['required', 'integer', 'min:0'],
            'max_residential_units' => ['nullable', 'integer', 'min:1'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = $this->normalizeSlug($validated['slug'] ?? null)
            ?? Str::slug($validated['name']);

        if ($slug === '') {
            $slug = 'plan-' . Str::lower(Str::random(6));
        }

        $slug = $this->ensureUniqueSlug($slug);

        Plan::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'price_kes' => $validated['price_kes'],
            'billing_period' => 'month',
            'max_residential_units' => $validated['max_residential_units'] ?? null,
            'is_active' => array_key_exists('is_active', $validated) ? (bool) $validated['is_active'] : true,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('system.plans.index')
            ->with('status', 'Plan created.');
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('plans', 'slug')->ignore($plan->id)],
            'price_kes' => ['required', 'integer', 'min:0'],
            'max_residential_units' => ['nullable', 'integer', 'min:1'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slugInput = $this->normalizeSlug($validated['slug'] ?? null);
        $slug = $slugInput ? $this->ensureUniqueSlug($slugInput, $plan->id) : $plan->slug;

        $plan->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'price_kes' => $validated['price_kes'],
            'max_residential_units' => $validated['max_residential_units'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('system.plans.index')
            ->with('status', 'Plan updated.');
    }

    public function destroy(Request $request, Plan $plan): RedirectResponse
    {
        $this->ensureAdmin($request);

        $plan->delete();

        return redirect()
            ->route('system.plans.index')
            ->with('status', 'Plan deleted.');
    }

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user?->role === 'admin' && empty($user->business_id), 403);
    }

    private function normalizeSlug(?string $slug): ?string
    {
        $slug = trim((string) $slug);

        return $slug === '' ? null : $slug;
    }

    private function ensureUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $baseSlug;
        $counter = 2;

        while (
            Plan::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
