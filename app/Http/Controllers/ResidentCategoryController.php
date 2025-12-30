<?php

namespace App\Http\Controllers;

use App\Models\ResidentCategory;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResidentCategoryController extends Controller
{
    public function index(): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;

        $categories = ResidentCategory::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        return view('residents.categories', [
            'categories' => $categories,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('resident_categories')->where(fn ($query) => $query->where('business_id', $business->id)),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        ResidentCategory::create([
            'business_id' => $business->id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? null,
        ]);

        return redirect()
            ->route('resident-categories.index')
            ->with('status', 'Category created.');
    }

    public function update(Request $request, ResidentCategory $category): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $category->business_id === (int) $business->id, 403);

        $data = $request->validateWithBag('editCategory', [
            'edit_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('resident_categories')
                    ->where(fn ($query) => $query->where('business_id', $business->id))
                    ->ignore($category->id),
            ],
            'edit_description' => ['nullable', 'string', 'max:500'],
            'edit_color' => ['nullable', 'string', 'max:20'],
        ]);

        $category->update([
            'name' => $data['edit_name'],
            'description' => $data['edit_description'] ?? null,
            'color' => $data['edit_color'] ?? null,
        ]);

        return redirect()
            ->route('resident-categories.index')
            ->with('status', 'Category updated.');
    }
}
