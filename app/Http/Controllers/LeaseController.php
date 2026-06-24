<?php
namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\Lease;
use App\Models\Resident;
use App\Models\PropertyUnit;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Lease::query()->with(['resident', 'unit.property'])->orderByDesc('start_date');
        if ($status = $request->query('status')) $query->where('status', $status);
        if ($search = $request->query('search')) $query->whereHas('resident', fn($q) => $q->where('name', 'like', "%$search%"));
        if ($ptype = $request->query('property_type')) $query->whereHas('unit.property', fn($q) => $q->where('property_type', $ptype));

        $leases = $query->get();
        $expiringSoon = Lease::where('status', 'active')->whereBetween('end_date', [now(), now()->addDays(60)])->with(['resident', 'unit.property'])->orderBy('end_date')->get();

        return view('leases.index', ['leases' => $leases, 'expiringSoon' => $expiringSoon, 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        $business   = BusinessContext::get() ?? auth()->user()?->business;
        $properties = $this->loadProperties($business);
        $residents  = $this->loadResidents($business);

        return view('leases.create', [
            'properties'     => $properties,
            'residents'      => $residents,
            'propertiesJson' => $this->buildPropertiesJson($properties, null),
            'navStats'       => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $isNewResident = $request->input('resident_mode') === 'new';

        $rules = [
            'unit_id'             => ['nullable', 'integer'],
            'start_date'          => ['required', 'date'],
            'end_date'            => ['required', 'date', 'after:start_date'],
            'rent_amount'         => ['required', 'numeric', 'min:0'],
            'deposit_amount'      => ['nullable', 'numeric', 'min:0'],
            'deposit_paid'        => ['boolean'],
            'renewal_notice_days' => ['nullable', 'integer', 'min:1'],
            'terms'               => ['nullable', 'string'],
            'notes'               => ['nullable', 'string'],
        ];

        if ($isNewResident) {
            $rules['new_resident_name']      = ['required', 'string', 'max:255'];
            $rules['new_resident_phone']     = ['nullable', 'string', 'max:30'];
            $rules['new_resident_email']     = ['nullable', 'email', 'max:255'];
            $rules['new_resident_id_number'] = ['nullable', 'string', 'max:50'];
            $rules['new_resident_move_in']   = ['nullable', 'date'];
        } else {
            $rules['resident_id'] = ['required', 'integer'];
        }

        $data = $request->validate($rules);

        // Prevent double-leasing the same unit
        if (!empty($data['unit_id'])) {
            $alreadyLeased = Lease::where('unit_id', $data['unit_id'])
                ->whereIn('status', ['active', 'renewed'])
                ->exists();
            if ($alreadyLeased) {
                return back()->withInput()
                    ->withErrors(['unit_id' => 'This unit / plot already has an active lease. End or terminate the existing lease first.']);
            }
        }

        if ($isNewResident) {
            $resident = Resident::create([
                'business_id'   => $business->id,
                'name'          => $data['new_resident_name'],
                'mobile_number' => $data['new_resident_phone'] ?? null,
                'email'         => $data['new_resident_email'] ?? null,
                'id_number'     => $data['new_resident_id_number'] ?? null,
                'move_in_date'  => $data['new_resident_move_in'] ?? null,
            ]);
            $residentId = $resident->id;
        } else {
            $residentId = $data['resident_id'];
        }

        Lease::create([
            'business_id'         => $business->id,
            'resident_id'         => $residentId,
            'unit_id'             => $data['unit_id'] ?? null,
            'start_date'          => $data['start_date'],
            'end_date'            => $data['end_date'],
            'rent_amount'         => $data['rent_amount'],
            'deposit_amount'      => $data['deposit_amount'] ?? null,
            'deposit_paid'        => $request->boolean('deposit_paid'),
            'renewal_notice_days' => $data['renewal_notice_days'] ?? null,
            'terms'               => $data['terms'] ?? null,
            'notes'               => $data['notes'] ?? null,
            'status'              => 'active',
        ]);

        // Mark the unit as occupied
        if (!empty($data['unit_id'])) {
            PropertyUnit::where('id', $data['unit_id'])->update(['occupancy_status' => 'occupied']);
        }

        return redirect()->route('leases.index')->with('status', 'Lease created successfully.');
    }

    public function show(Lease $lease): View
    {
        $lease->load(['resident', 'unit.property']);
        return view('leases.show', ['lease' => $lease, 'navStats' => $this->navigationStats()]);
    }

    public function edit(Lease $lease): View
    {
        $business   = BusinessContext::get() ?? auth()->user()?->business;
        $properties = $this->loadProperties($business);
        $residents  = $this->loadResidents($business);

        return view('leases.edit', [
            'lease'          => $lease->load(['resident', 'unit.property']),
            'properties'     => $properties,
            'residents'      => $residents,
            // Exclude this lease's own unit from the "leased" lock so it stays selectable
            'propertiesJson' => $this->buildPropertiesJson($properties, $lease->unit_id),
            'navStats'       => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, Lease $lease): RedirectResponse
    {
        $this->authorize($request, $lease->business_id);
        $business      = BusinessContext::get() ?? $request->user()?->business;
        $isNewResident = $request->input('resident_mode') === 'new';

        $rules = [
            'unit_id'             => ['nullable', 'integer'],
            'start_date'          => ['required', 'date'],
            'end_date'            => ['required', 'date', 'after:start_date'],
            'rent_amount'         => ['required', 'numeric', 'min:0'],
            'deposit_amount'      => ['nullable', 'numeric', 'min:0'],
            'deposit_paid'        => ['boolean'],
            'status'              => ['required', 'in:active,expired,terminated,renewed'],
            'renewal_notice_days' => ['nullable', 'integer', 'min:1'],
            'terms'               => ['nullable', 'string'],
            'notes'               => ['nullable', 'string'],
        ];

        if ($isNewResident) {
            $rules['new_resident_name']      = ['required', 'string', 'max:255'];
            $rules['new_resident_phone']     = ['nullable', 'string', 'max:30'];
            $rules['new_resident_email']     = ['nullable', 'email', 'max:255'];
            $rules['new_resident_id_number'] = ['nullable', 'string', 'max:50'];
            $rules['new_resident_move_in']   = ['nullable', 'date'];
        } else {
            $rules['resident_id'] = ['required', 'integer'];
        }

        $data = $request->validate($rules);

        // Prevent assigning to a unit that already has an active lease (exclude self)
        if (!empty($data['unit_id']) && (int) $data['unit_id'] !== (int) $lease->unit_id) {
            $alreadyLeased = Lease::where('unit_id', $data['unit_id'])
                ->whereIn('status', ['active', 'renewed'])
                ->where('id', '!=', $lease->id)
                ->exists();
            if ($alreadyLeased) {
                return back()->withInput()
                    ->withErrors(['unit_id' => 'This unit / plot already has an active lease. End or terminate the existing lease first.']);
            }
        }

        if ($isNewResident) {
            $resident = Resident::create([
                'business_id'   => $business->id,
                'name'          => $data['new_resident_name'],
                'mobile_number' => $data['new_resident_phone'] ?? null,
                'email'         => $data['new_resident_email'] ?? null,
                'id_number'     => $data['new_resident_id_number'] ?? null,
                'move_in_date'  => $data['new_resident_move_in'] ?? null,
            ]);
            $residentId = $resident->id;
        } else {
            $residentId = $data['resident_id'];
        }

        $oldUnitId  = $lease->unit_id;
        $newUnitId  = $data['unit_id'] ?? null;
        $newStatus  = $data['status'];

        $lease->update([
            'resident_id'         => $residentId,
            'unit_id'             => $newUnitId,
            'start_date'          => $data['start_date'],
            'end_date'            => $data['end_date'],
            'rent_amount'         => $data['rent_amount'],
            'deposit_amount'      => $data['deposit_amount'] ?? null,
            'deposit_paid'        => $request->boolean('deposit_paid'),
            'status'              => $newStatus,
            'renewal_notice_days' => $data['renewal_notice_days'] ?? null,
            'terms'               => $data['terms'] ?? null,
            'notes'               => $data['notes'] ?? null,
        ]);

        // Sync unit occupancy status based on lease status
        $isActive = in_array($newStatus, ['active', 'renewed']);

        // If unit changed, free the old unit
        if ($oldUnitId && $oldUnitId !== $newUnitId) {
            PropertyUnit::where('id', $oldUnitId)->update(['occupancy_status' => 'vacant']);
        }

        // Mark new (or unchanged) unit as occupied or vacant based on lease status
        if ($newUnitId) {
            PropertyUnit::where('id', $newUnitId)
                ->update(['occupancy_status' => $isActive ? 'occupied' : 'vacant']);
        }

        return redirect()->route('leases.show', $lease)->with('status', 'Lease updated.');
    }

    public function destroy(Request $request, Lease $lease): RedirectResponse
    {
        $this->authorize($request, $lease->business_id);
        $unitId = $lease->unit_id;
        $lease->delete();
        // Free the unit when lease is deleted
        if ($unitId) {
            PropertyUnit::where('id', $unitId)->update(['occupancy_status' => 'vacant']);
        }
        return redirect()->route('leases.index')->with('status', 'Lease deleted.');
    }

    private function authorize(Request $request, int $businessId): void
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business && (int)$business->id === $businessId, 403);
    }

    private function loadProperties($business)
    {
        return EstateProperty::with(['units' => fn ($q) => $q->orderBy('unit_number')])
            ->when($business, fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('name')
            ->get();
    }

    private function loadResidents($business)
    {
        return Resident::when($business, fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('name')->get();
    }

    /**
     * Build the JSON-safe properties array for the form cascade.
     * $excludeUnitId — unit that should NOT be flagged as leased (used in edit to keep current unit selectable).
     */
    private function buildPropertiesJson($properties, ?int $excludeUnitId)
    {
        // IDs of units that already have an active/renewed lease
        $leasedUnitIds = Lease::whereIn('status', ['active', 'renewed'])
            ->when($excludeUnitId, fn ($q) => $q->where('unit_id', '!=', $excludeUnitId))
            ->pluck('unit_id')
            ->flip()        // flip for O(1) lookup
            ->all();

        return $properties->map(fn ($p) => [
            'id'    => $p->id,
            'name'  => $p->name,
            'type'  => $p->property_type,
            'units' => $p->units->map(fn ($u) => [
                'id'     => $u->id,
                'number' => $u->unit_number,
                'status' => $u->occupancy_status,
                'rent'   => (float) $u->rent_amount,
                'leased' => isset($leasedUnitIds[$u->id]),
            ])->values()->all(),
        ])->values();
    }
}
