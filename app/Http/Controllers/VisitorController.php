<?php
namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\Resident;
use App\Models\Visitor;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Visitor::query()->with(['property', 'host'])->orderByDesc('check_in_at');
        if ($type = $request->query('type')) $query->where('visitor_type', $type);
        if ($request->query('active')) $query->whereNotNull('check_in_at')->whereNull('check_out_at');
        if ($search = $request->query('search')) $query->where('visitor_name', 'like', "%$search%");

        return view('visitors.index', [
            'visitors' => $query->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        return view('visitors.create', [
            'properties' => EstateProperty::orderBy('name')->get(),
            'residents' => Resident::orderBy('name')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'visitor_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'vehicle_registration' => ['nullable', 'string', 'max:20'],
            'host_resident_id' => ['nullable', 'integer'],
            'host_name' => ['nullable', 'string', 'max:255'],
            'purpose' => ['nullable', 'string', 'max:255'],
            'visitor_type' => ['required', 'in:visitor,delivery'],
            'badge_number' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['check_in_at'] = now();
        Visitor::create(array_merge($data, ['business_id' => $business->id]));

        return redirect()->route('visitors.index')->with('status', 'Visitor checked in.');
    }

    public function show(Visitor $visitor): View
    {
        $visitor->load(['property', 'host']);
        return view('visitors.show', ['visitor' => $visitor, 'navStats' => $this->navigationStats()]);
    }

    public function checkout(Request $request, Visitor $visitor): RedirectResponse
    {
        $visitor->update(['check_out_at' => now()]);
        return redirect()->route('visitors.index')->with('status', 'Visitor checked out.');
    }

    public function destroy(Visitor $visitor): RedirectResponse
    {
        $visitor->delete();
        return redirect()->route('visitors.index')->with('status', 'Visitor record deleted.');
    }
}
