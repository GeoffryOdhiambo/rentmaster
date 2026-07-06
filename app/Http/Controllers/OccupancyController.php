<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\EstateProperty;
use App\Models\Lease;
use App\Models\PropertyUnit;
use App\Models\Resident;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OccupancyController extends Controller
{
    public function index(): View
    {
        $business   = BusinessContext::get();
        $properties = EstateProperty::with([
            'units.resident',
            'units.leases' => fn ($q) => $q->whereIn('status', ['active', 'renewed'])->with('resident')->latest('start_date')->limit(1),
        ])
        ->when($business, fn ($q) => $q->where('business_id', $business->id))
        ->orderBy('name')->get();

        $allUnits = $properties->flatMap->units;
        $stats = [
            'total'       => $allUnits->count(),
            'occupied'    => $allUnits->where('occupancy_status', 'occupied')->count(),
            'vacant'      => $allUnits->where('occupancy_status', 'vacant')->count(),
            'reserved'    => $allUnits->where('occupancy_status', 'reserved')->count(),
            'maintenance' => $allUnits->where('occupancy_status', 'maintenance')->count(),
        ];

        return view('occupancy.index', [
            'properties' => $properties,
            'stats'      => $stats,
            'navStats'   => $this->navigationStats(),
        ]);
    }

    public function assign(PropertyUnit $unit): View
    {
        $unit->load(['property', 'resident']);

        // Only show residents who belong to this property:
        // 1. Directly assigned to a unit in this property, OR
        // 2. Have an active lease on a unit in this property
        $residents = Resident::orderBy('name')
            ->where(function ($q) use ($unit) {
                // Direct assignment to this property
                $q->whereHas('unit', fn ($uq) => $uq->where('property_id', $unit->property_id))
                  // OR has an active lease in this property
                  ->orWhereHas('leases', fn ($lq) => $lq->whereIn('status', ['active', 'renewed'])
                      ->whereHas('unit', fn ($uq) => $uq->where('property_id', $unit->property_id)));
            })
            ->get();

        // Also find any lease-based occupant currently in this unit
        $activeLease = Lease::where('unit_id', $unit->id)
            ->whereIn('status', ['active', 'renewed'])
            ->with('resident')
            ->latest('start_date')
            ->first();

        return view('occupancy.assign', [
            'unit'        => $unit,
            'residents'   => $residents,
            'activeLease' => $activeLease,
            'navStats'    => $this->navigationStats(),
        ]);
    }

    public function doAssign(Request $request, PropertyUnit $unit): RedirectResponse
    {
        $data = $request->validate([
            'resident_id'  => ['required', 'integer', 'exists:residents,id'],
            'move_in_date' => ['required', 'date'],
            'notes'        => ['nullable', 'string', 'max:500'],
        ]);

        $resident = Resident::findOrFail($data['resident_id']);

        if (($resident->status ?? 'active') === 'blacklisted') {
            return back()->withErrors(['resident_id' => 'This resident is blacklisted and cannot be assigned to a unit.']);
        }

        // Free the resident's OLD unit if they are being transferred
        if ($resident->property_unit_id && $resident->property_unit_id !== $unit->id) {
            $oldUnit = PropertyUnit::find($resident->property_unit_id);
            if ($oldUnit) {
                // Only mark old unit vacant if no other resident/lease is on it
                $oldUnitStillOccupied = Resident::where('property_unit_id', $oldUnit->id)
                    ->where('id', '!=', $resident->id)
                    ->exists();
                if (! $oldUnitStillOccupied) {
                    $oldUnit->update(['occupancy_status' => PropertyUnit::STATUS_VACANT]);
                }
            }
        }

        // Release any existing occupant already in the target unit
        Resident::where('property_unit_id', $unit->id)
            ->where('id', '!=', $resident->id)
            ->update(['property_unit_id' => null, 'move_out_date' => $data['move_in_date']]);

        $resident->update([
            'property_unit_id' => $unit->id,
            'move_in_date'     => $data['move_in_date'],
            'move_out_date'    => null,
        ]);

        $unit->update(['occupancy_status' => PropertyUnit::STATUS_OCCUPIED]);

        return redirect()->route('occupancy.index')
            ->with('status', "{$resident->name} successfully moved into Unit {$unit->unit_number}.");
    }

    public function release(PropertyUnit $unit): View
    {
        $unit->load(['property', 'resident']);

        // Also find active lease if no directly-assigned resident
        $activeLease = null;
        if (! $unit->resident) {
            $activeLease = Lease::where('unit_id', $unit->id)
                ->whereIn('status', ['active', 'renewed'])
                ->with('resident')
                ->latest('start_date')
                ->first();

            abort_if(! $activeLease, 404, 'No resident or active lease assigned to this unit.');
        }

        return view('occupancy.release', [
            'unit'        => $unit,
            'activeLease' => $activeLease,
            'navStats'    => $this->navigationStats(),
        ]);
    }

    public function doRelease(Request $request, PropertyUnit $unit): RedirectResponse
    {
        $data = $request->validate([
            'move_out_date' => ['required', 'date'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ]);

        $unit->load('resident');
        $resident     = $unit->resident;
        $activeLease  = Lease::where('unit_id', $unit->id)
            ->whereIn('status', ['active', 'renewed'])
            ->with('resident')
            ->latest('start_date')
            ->first();

        $residentName = $resident?->name ?? $activeLease?->resident?->name ?? 'Resident';

        // Release directly-assigned resident
        if ($resident) {
            $resident->update([
                'property_unit_id' => null,
                'move_out_date'    => $data['move_out_date'],
            ]);
        }

        // Terminate active lease
        if ($activeLease) {
            $oldLeaseStatus = $activeLease->status;
            $activeLease->update(['status' => 'terminated', 'end_date' => $data['move_out_date']]);

            // Audit trail for lease termination via Occupancy Board
            AuditLog::create([
                'business_id'     => $unit->property?->business_id,
                'actor_user_id'   => auth()->id(),
                'action'          => 'lease.terminated_via_occupancy_board',
                'auditable_type'  => Lease::class,
                'auditable_id'    => $activeLease->id,
                'old_values'      => ['status' => $oldLeaseStatus, 'end_date' => $activeLease->getOriginal('end_date')],
                'new_values'      => ['status' => 'terminated', 'end_date' => $data['move_out_date']],
                'meta'            => [
                    'unit_id'        => $unit->id,
                    'unit_number'    => $unit->unit_number,
                    'resident_name'  => $residentName,
                    'notes'          => $data['notes'] ?? null,
                    'move_out_date'  => $data['move_out_date'],
                ],
                'route'           => request()->route()?->getName(),
                'method'          => request()->method(),
                'url'             => request()->fullUrl(),
                'ip'              => request()->ip(),
                'user_agent'      => request()->userAgent(),
            ]);
        }

        $unit->update(['occupancy_status' => PropertyUnit::STATUS_VACANT]);

        return redirect()->route('occupancy.index')
            ->with('status', "Unit {$unit->unit_number} released. {$residentName} has been moved out.");
    }
}
