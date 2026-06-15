<?php

namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\PropertyUnit;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropertyUnitController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;

        $data = $request->validate([
            'property_id' => [
                'nullable',
                Rule::exists('properties', 'id')
                    ->when($business, fn ($rule) => $rule->where(fn ($query) => $query->where('business_id', $business->id))),
            ],
        ]);

        $selectedPropertyId = $data['property_id'] ?? null;

        $properties = EstateProperty::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->with(['units' => fn ($query) => $query->orderBy('unit_number')])
            ->withCount([
                'units',
                'units as vacant_units_count' => fn ($query) => $query->where('occupancy_status', PropertyUnit::STATUS_VACANT),
                'units as occupied_units_count' => fn ($query) => $query->where('occupancy_status', PropertyUnit::STATUS_OCCUPIED),
            ])
            ->when($selectedPropertyId, fn ($query) => $query->whereKey($selectedPropertyId))
            ->orderBy('name')
            ->get();

        $propertyOptions = EstateProperty::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        $units = PropertyUnit::query()
            ->with('property')
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->when($selectedPropertyId, fn ($query) => $query->where('property_id', $selectedPropertyId))
            ->orderBy('property_id')
            ->orderBy('unit_number')
            ->get();

        return view('units.index', [
            'properties' => $properties,
            'propertyOptions' => $propertyOptions,
            'units' => $units,
            'selectedPropertyId' => $selectedPropertyId,
            'statuses' => PropertyUnit::statuses(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;

        $properties = EstateProperty::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        return view('units.create', [
            'properties' => $properties,
            'statuses' => PropertyUnit::statuses(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $this->validatedUnitData($request, $business->id);

        PropertyUnit::create([
            'business_id' => $business->id,
            'property_id' => $data['property_id'],
            'unit_number' => $data['unit_number'],
            'type' => $data['type'] ?? null,
            'rent_amount' => $data['rent_amount'] ?? 0,
            'occupancy_status' => $data['occupancy_status'],
        ]);

        return redirect()
            ->route('units.index', ['property_id' => $data['property_id']])
            ->with('status', 'Unit added.');
    }

    public function edit(Request $request, PropertyUnit $unit): View
    {
        $business = $this->authorizeUnit($request, $unit);

        $properties = EstateProperty::query()
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->get();

        return view('units.edit', [
            'unit' => $unit->load('property'),
            'properties' => $properties,
            'statuses' => PropertyUnit::statuses(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, PropertyUnit $unit): RedirectResponse
    {
        $business = $this->authorizeUnit($request, $unit);
        $data = $this->validatedUnitData($request, $business->id, $unit);

        $unit->update([
            'property_id' => $data['property_id'],
            'unit_number' => $data['unit_number'],
            'type' => $data['type'] ?? null,
            'rent_amount' => $data['rent_amount'] ?? 0,
            'occupancy_status' => $data['occupancy_status'],
        ]);

        return redirect()
            ->route('units.index')
            ->with('status', 'Unit updated.');
    }

    private function validatedUnitData(Request $request, int $businessId, ?PropertyUnit $unit = null): array
    {
        return $request->validate([
            'property_id' => [
                'required',
                Rule::exists('properties', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
            'unit_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('property_units')
                    ->where(fn ($query) => $query->where('property_id', $request->input('property_id')))
                    ->ignore($unit?->id),
            ],
            'type' => ['nullable', 'string', 'max:120'],
            'rent_amount' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'occupancy_status' => ['required', Rule::in(array_keys(PropertyUnit::statuses()))],
        ]);
    }

    private function authorizeUnit(Request $request, PropertyUnit $unit)
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $unit->business_id === (int) $business->id, 403);

        return $business;
    }
}
