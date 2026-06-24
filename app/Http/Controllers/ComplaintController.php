<?php
namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\EstateProperty;
use App\Models\PropertyUnit;
use App\Models\Resident;
use App\Models\User;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $query = Complaint::query()->with(['property', 'unit', 'resident'])->orderByDesc('created_at');
        if ($status = $request->query('status')) $query->where('status', $status);
        if ($priority = $request->query('priority')) $query->where('priority', $priority);
        if ($search = $request->query('search')) $query->where('subject', 'like', "%$search%");

        return view('complaints.index', [
            'complaints' => $query->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        return view('complaints.create', [
            'properties' => EstateProperty::orderBy('name')->get(),
            'units' => PropertyUnit::with('property')->orderBy('unit_number')->get(),
            'residents' => Resident::orderBy('name')->get(),
            'users' => User::whereNotNull('business_id')->orderBy('name')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'unit_id' => ['nullable', 'integer'],
            'resident_id' => ['nullable', 'integer'],
            'type' => ['required', 'string'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'assigned_to' => ['nullable', 'integer'],
        ]);

        Complaint::create(array_merge($data, ['business_id' => $business->id, 'status' => 'open']));

        return redirect()->route('complaints.index')->with('status', 'Complaint logged.');
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load(['property', 'unit', 'resident', 'assignedUser']);
        return view('complaints.show', ['complaint' => $complaint, 'navStats' => $this->navigationStats()]);
    }

    public function edit(Complaint $complaint): View
    {
        return view('complaints.edit', [
            'complaint' => $complaint,
            'properties' => EstateProperty::orderBy('name')->get(),
            'units' => PropertyUnit::with('property')->orderBy('unit_number')->get(),
            'residents' => Resident::orderBy('name')->get(),
            'users' => User::whereNotNull('business_id')->orderBy('name')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, Complaint $complaint): RedirectResponse
    {
        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'unit_id' => ['nullable', 'integer'],
            'resident_id' => ['nullable', 'integer'],
            'type' => ['required', 'string'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'status' => ['required', 'in:open,in_progress,resolved'],
            'assigned_to' => ['nullable', 'integer'],
            'resolution_notes' => ['nullable', 'string'],
        ]);

        if ($data['status'] === 'resolved' && !$complaint->resolved_at) {
            $data['resolved_at'] = now();
        }

        $complaint->update($data);
        return redirect()->route('complaints.show', $complaint)->with('status', 'Complaint updated.');
    }

    public function destroy(Complaint $complaint): RedirectResponse
    {
        $complaint->delete();
        return redirect()->route('complaints.index')->with('status', 'Complaint deleted.');
    }
}
