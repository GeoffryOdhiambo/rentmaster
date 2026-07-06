<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\ResidentVehicle;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResidentVehicleController extends Controller
{
    public function store(Request $request, Resident $resident): RedirectResponse
    {
        $business = BusinessContext::get();

        $data = $request->validate([
            'plate_number' => 'required|string|max:30',
            'make'         => 'nullable|string|max:80',
            'model'        => 'nullable|string|max:80',
            'color'        => 'nullable|string|max:40',
            'year'         => 'nullable|integer|min:1950|max:' . (date('Y') + 1),
            'vehicle_type' => 'nullable|string|in:' . implode(',', array_keys(ResidentVehicle::TYPES)),
            'notes'        => 'nullable|string|max:500',
        ]);

        $data['business_id'] = $business?->id ?? $resident->business_id;
        $data['resident_id'] = $resident->id;

        $resident->vehicles()->create($data);

        return back()->with('success', 'Vehicle registered successfully.');
    }

    public function destroy(Resident $resident, ResidentVehicle $vehicle): RedirectResponse
    {
        abort_if($vehicle->resident_id !== $resident->id, 403);

        $vehicle->delete();

        return back()->with('success', 'Vehicle removed.');
    }
}
