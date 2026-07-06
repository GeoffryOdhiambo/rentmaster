<?php
namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\ParkingSlot;
use App\Models\Resident;
use App\Models\PropertyUnit;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParkingSlotController extends Controller
{
    public function index(Request $request): View
    {
        $query = ParkingSlot::query()->with(['property', 'resident'])->orderBy('slot_number');
        if ($status = $request->query('status')) $query->where('status', $status);

        $all = $query->get();
        return view('parking.index', [
            'parkingSlots'  => $all,
            'availableCount' => $all->where('status', 'available')->count(),
            'occupiedCount'  => $all->where('status', 'occupied')->count(),
            'reservedCount'  => $all->where('status', 'reserved')->count(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        $residents = Resident::with(['unit', 'leases' => fn ($q) => $q->whereIn('status', ['active','renewed'])->with('unit')])->orderBy('name')->get();
        return view('parking.create', [
            'properties' => EstateProperty::orderBy('name')->get(),
            'residents'  => $residents,
            'residentPropertyMap' => $this->buildResidentPropertyMap($residents),
            'navStats'   => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'slot_number' => ['required', 'string', 'max:50'],
            'type' => ['required', 'in:covered,open,disabled'],
            'monthly_fee' => ['nullable', 'numeric', 'min:0'],
            'assigned_to_resident_id' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['status'] = !empty($data['assigned_to_resident_id']) ? 'occupied' : 'available';
        ParkingSlot::create(array_merge($data, ['business_id' => $business->id]));
        return redirect()->route('parking.index')->with('status', 'Parking slot added.');
    }

    public function show(ParkingSlot $parkingSlot): View
    {
        $parkingSlot->load(['property', 'resident']);
        return view('parking.show', ['slot' => $parkingSlot, 'navStats' => $this->navigationStats()]);
    }

    public function edit(ParkingSlot $parkingSlot): View
    {
        $residents = Resident::with(['unit', 'leases' => fn ($q) => $q->whereIn('status', ['active','renewed'])->with('unit')])->orderBy('name')->get();
        return view('parking.edit', [
            'slot'       => $parkingSlot,
            'properties' => EstateProperty::orderBy('name')->get(),
            'residents'  => $residents,
            'residentPropertyMap' => $this->buildResidentPropertyMap($residents),
            'navStats'   => $this->navigationStats(),
        ]);
    }

    private function buildResidentPropertyMap($residents): array
    {
        $map = [];
        foreach ($residents as $r) {
            // Direct unit assignment
            $propId = $r->unit?->property_id;
            // Fallback: active/renewed lease unit
            if (!$propId) {
                $propId = $r->leases->first()?->unit?->property_id;
            }
            $map[$r->id] = $propId;
        }
        return $map;
    }

    public function update(Request $request, ParkingSlot $parkingSlot): RedirectResponse
    {
        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'slot_number' => ['required', 'string', 'max:50'],
            'type' => ['required', 'in:covered,open,disabled'],
            'status' => ['required', 'in:available,occupied,reserved'],
            'monthly_fee' => ['nullable', 'numeric', 'min:0'],
            'assigned_to_resident_id' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['status'] = !empty($data['assigned_to_resident_id']) ? 'occupied' : ($data['status'] ?? 'available');
        $parkingSlot->update($data);
        return redirect()->route('parking.index')->with('status', 'Parking slot updated.');
    }

    public function destroy(ParkingSlot $parkingSlot): RedirectResponse
    {
        $parkingSlot->delete();
        return redirect()->route('parking.index')->with('status', 'Parking slot deleted.');
    }
}
