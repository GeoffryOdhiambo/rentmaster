<?php
namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\StaffMember;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffMemberController extends Controller
{
    public function index(Request $request): View
    {
        $query = StaffMember::query()->with('property')->orderBy('name');
        if ($role = $request->query('role')) $query->where('role', $role);
        if ($status = $request->query('status')) $query->where('status', $status);
        if ($search = $request->query('search')) $query->where('name', 'like', "%$search%");

        return view('staff.index', ['staff' => $query->get(), 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        return view('staff.create', ['properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'role' => ['required', 'string'],
            'employment_type' => ['required', 'string'],
            'hire_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        StaffMember::create(array_merge($data, ['business_id' => $business->id, 'status' => 'active']));
        return redirect()->route('staff.index')->with('status', 'Staff member added.');
    }

    public function show(StaffMember $staffMember): View
    {
        $staffMember->load('property');
        return view('staff.show', ['member' => $staffMember, 'navStats' => $this->navigationStats()]);
    }

    public function edit(StaffMember $staffMember): View
    {
        return view('staff.edit', ['member' => $staffMember, 'properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function update(Request $request, StaffMember $staffMember): RedirectResponse
    {
        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'role' => ['required', 'string'],
            'employment_type' => ['required', 'string'],
            'hire_date' => ['nullable', 'date'],
            'termination_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,terminated'],
            'notes' => ['nullable', 'string'],
        ]);
        $staffMember->update($data);
        return redirect()->route('staff.show', $staffMember)->with('status', 'Staff record updated.');
    }

    public function destroy(StaffMember $staffMember): RedirectResponse
    {
        $staffMember->delete();
        return redirect()->route('staff.index')->with('status', 'Staff record deleted.');
    }
}
