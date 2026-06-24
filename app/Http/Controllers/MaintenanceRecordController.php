<?php

namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\MaintenanceRecord;
use App\Models\PropertyUnit;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaintenanceRecordController extends Controller
{
    public function index(Request $request): View
    {
        $query = MaintenanceRecord::query()
            ->with(['property', 'unit'])
            ->orderByDesc('date')
            ->orderByDesc('id');

        if ($search = $request->query('search')) {
            $query->where('issue', 'like', "%{$search}%");
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $records = $query->get();
        $properties = EstateProperty::orderBy('name')->get();

        return view('maintenance.records.index', [
            'records'    => $records,
            'properties' => $properties,
            'navStats'   => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        $properties = EstateProperty::orderBy('name')->get();
        $units = PropertyUnit::orderBy('unit_number')->get();

        return view('maintenance.records.create', [
            'properties' => $properties,
            'units'      => $units,
            'navStats'   => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'unit_id'     => ['nullable', 'integer'],
            'issue'       => ['required', 'string', 'max:500'],
            'cost'        => ['nullable', 'numeric', 'min:0'],
            'date'        => ['required', 'date'],
            'status'      => ['required', 'in:pending,ongoing,completed'],
            'notes'       => ['nullable', 'string', 'max:2000'],
        ]);

        MaintenanceRecord::create(array_merge($data, ['business_id' => $business->id]));

        return redirect()->route('maintenance.records.index')->with('status', 'Maintenance record added.');
    }

    public function show(MaintenanceRecord $maintenanceRecord): View
    {
        $maintenanceRecord->load(['property', 'unit', 'scheduledService']);

        return view('maintenance.records.show', [
            'record'   => $maintenanceRecord,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function edit(MaintenanceRecord $maintenanceRecord): View
    {
        $properties = EstateProperty::orderBy('name')->get();
        $units = PropertyUnit::orderBy('unit_number')->get();

        return view('maintenance.records.edit', [
            'record'     => $maintenanceRecord,
            'properties' => $properties,
            'units'      => $units,
            'navStats'   => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $this->authorizeRecord($request, $maintenanceRecord);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'unit_id'     => ['nullable', 'integer'],
            'issue'       => ['required', 'string', 'max:500'],
            'cost'        => ['nullable', 'numeric', 'min:0'],
            'date'        => ['required', 'date'],
            'status'      => ['required', 'in:pending,ongoing,completed'],
            'notes'       => ['nullable', 'string', 'max:2000'],
        ]);

        $maintenanceRecord->update($data);

        return redirect()->route('maintenance.records.show', $maintenanceRecord)->with('status', 'Record updated.');
    }

    public function destroy(Request $request, MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $this->authorizeRecord($request, $maintenanceRecord);
        $maintenanceRecord->delete();

        return redirect()->route('maintenance.records.index')->with('status', 'Maintenance record deleted.');
    }

    public function updateStatus(Request $request, MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $this->authorizeRecord($request, $maintenanceRecord);

        $data = $request->validate([
            'status' => ['required', 'in:pending,ongoing,completed'],
        ]);

        $maintenanceRecord->update($data);

        return redirect()->route('maintenance.records.show', $maintenanceRecord)->with('status', 'Status updated.');
    }

    private function authorizeRecord(Request $request, MaintenanceRecord $record): void
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $record->business_id === (int) $business->id, 403);
    }
}
