<?php
namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\PropertyUnit;
use App\Models\Resident;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OccupancyController extends Controller
{
    public function index(): View
    {
        $properties = EstateProperty::with(['units.resident'])->orderBy('name')->get();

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

        $residents = Resident::orderBy('name')
            ->where(fn($q) => $q->whereNull('property_unit_id')->orWhere('property_unit_id', $unit->id))
            ->get();

        return view('occupancy.assign', [
            'unit'      => $unit,
            'residents' => $residents,
            'navStats'  => $this->navigationStats(),
        ]);
    }

    public function doAssign(Request $request, PropertyUnit $unit): RedirectResponse
    {
        $data = $request->validate([
            'resident_id'  => ['required', 'integer', 'exists:residents,id'],
            'move_in_date' => ['required', 'date'],
            'notes'        => ['nullable', 'string', 'max:500'],
        ]);

        // Release any existing occupant from this unit first
        Resident::where('property_unit_id', $unit->id)
            ->where('id', '!=', $data['resident_id'])
            ->update(['property_unit_id' => null]);

        $resident = Resident::findOrFail($data['resident_id']);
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

        abort_if(!$unit->resident, 404, 'No resident assigned to this unit.');

        return view('occupancy.release', [
            'unit'     => $unit,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function doRelease(Request $request, PropertyUnit $unit): RedirectResponse
    {
        $data = $request->validate([
            'move_out_date' => ['required', 'date'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ]);

        $resident = $unit->resident;
        $residentName = $resident?->name ?? 'Resident';

        if ($resident) {
            $resident->update([
                'property_unit_id' => null,
                'move_out_date'    => $data['move_out_date'],
            ]);
        }

        $unit->update(['occupancy_status' => PropertyUnit::STATUS_VACANT]);

        return redirect()->route('occupancy.index')
            ->with('status', "Unit {$unit->unit_number} released. {$residentName} has been moved out.");
    }
}
