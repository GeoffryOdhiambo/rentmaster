<?php

namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;

        $properties = EstateProperty::query()
            ->withCount('units')
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        return view('properties.index', [
            'properties' => $properties,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        return view('properties.create', [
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
                Rule::unique('properties')->where(fn ($query) => $query->where('business_id', $business->id)),
            ],
            'property_type' => ['required', 'in:block,estate'],
            'location'      => ['nullable', 'string', 'max:255'],
            'description'   => ['nullable', 'string', 'max:1000'],
        ]);

        EstateProperty::create([
            'business_id'   => $business->id,
            'name'          => $data['name'],
            'property_type' => $data['property_type'],
            'location'      => $data['location'] ?? null,
            'description'   => $data['description'] ?? null,
        ]);

        return redirect()
            ->route('properties.index')
            ->with('status', 'Property added.');
    }

    public function edit(Request $request, EstateProperty $property): View
    {
        $this->authorizeProperty($request, $property);

        return view('properties.edit', [
            'property' => $property,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, EstateProperty $property): RedirectResponse
    {
        $business = $this->authorizeProperty($request, $property);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('properties')
                    ->where(fn ($query) => $query->where('business_id', $business->id))
                    ->ignore($property->id),
            ],
            'property_type' => ['required', 'in:block,estate'],
            'location'      => ['nullable', 'string', 'max:255'],
            'description'   => ['nullable', 'string', 'max:1000'],
        ]);

        $property->update($data);

        return redirect()
            ->route('properties.index')
            ->with('status', 'Property updated.');
    }

    private function authorizeProperty(Request $request, EstateProperty $property)
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $property->business_id === (int) $business->id, 403);

        return $business;
    }
}
