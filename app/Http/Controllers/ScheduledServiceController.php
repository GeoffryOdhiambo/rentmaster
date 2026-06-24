<?php

namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\MaintenanceRecord;
use App\Models\PropertyUnit;
use App\Models\ScheduledService;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduledServiceController extends Controller
{
    public function index(): View
    {
        $services = ScheduledService::query()
            ->with(['property', 'unit'])
            ->orderBy('next_service_date')
            ->get();

        return view('maintenance.services.index', [
            'services' => $services,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        $properties = EstateProperty::orderBy('name')->get();
        $units = PropertyUnit::orderBy('unit_number')->get();

        return view('maintenance.services.create', [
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
            'property_id'       => ['nullable', 'integer'],
            'unit_id'           => ['nullable', 'integer'],
            'service_name'      => ['required', 'string', 'max:255'],
            'description'       => ['nullable', 'string', 'max:2000'],
            'frequency'         => ['required', 'in:one_time,weekly,monthly,quarterly,yearly'],
            'next_service_date' => ['required', 'date'],
            'estimated_cost'    => ['nullable', 'numeric', 'min:0'],
            'notes'             => ['nullable', 'string', 'max:2000'],
        ]);

        ScheduledService::create(array_merge($data, ['business_id' => $business->id]));

        return redirect()->route('maintenance.services.index')->with('status', 'Scheduled service added.');
    }

    public function show(ScheduledService $scheduledService): View
    {
        $scheduledService->load(['property', 'unit']);

        return view('maintenance.services.show', [
            'service'  => $scheduledService,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function edit(ScheduledService $scheduledService): View
    {
        $properties = EstateProperty::orderBy('name')->get();
        $units = PropertyUnit::orderBy('unit_number')->get();

        return view('maintenance.services.edit', [
            'service'    => $scheduledService,
            'properties' => $properties,
            'units'      => $units,
            'navStats'   => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, ScheduledService $scheduledService): RedirectResponse
    {
        $this->authorizeService($request, $scheduledService);

        $data = $request->validate([
            'property_id'       => ['nullable', 'integer'],
            'unit_id'           => ['nullable', 'integer'],
            'service_name'      => ['required', 'string', 'max:255'],
            'description'       => ['nullable', 'string', 'max:2000'],
            'frequency'         => ['required', 'in:one_time,weekly,monthly,quarterly,yearly'],
            'next_service_date' => ['required', 'date'],
            'estimated_cost'    => ['nullable', 'numeric', 'min:0'],
            'notes'             => ['nullable', 'string', 'max:2000'],
        ]);

        $scheduledService->update($data);

        return redirect()->route('maintenance.services.show', $scheduledService)->with('status', 'Service updated.');
    }

    public function destroy(Request $request, ScheduledService $scheduledService): RedirectResponse
    {
        $this->authorizeService($request, $scheduledService);
        $scheduledService->delete();

        return redirect()->route('maintenance.services.index')->with('status', 'Scheduled service deleted.');
    }

    public function complete(Request $request, ScheduledService $scheduledService): RedirectResponse
    {
        $business = $this->authorizeService($request, $scheduledService);

        $completionDate = now()->toDateString();

        MaintenanceRecord::create([
            'business_id'          => $business->id,
            'property_id'          => $scheduledService->property_id,
            'unit_id'              => $scheduledService->unit_id,
            'issue'                => $scheduledService->service_name,
            'cost'                 => $scheduledService->estimated_cost,
            'date'                 => $completionDate,
            'status'               => MaintenanceRecord::STATUS_COMPLETED,
            'notes'                => $scheduledService->description,
            'scheduled_service_id' => $scheduledService->id,
        ]);

        $scheduledService->advanceNextServiceDate();

        return redirect()->route('maintenance.services.index')
            ->with('status', 'Service marked as completed and maintenance record created.');
    }

    private function authorizeService(Request $request, ScheduledService $service)
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $service->business_id === (int) $business->id, 403);

        return $business;
    }
}
