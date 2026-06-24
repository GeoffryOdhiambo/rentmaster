<?php
namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\Incident;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncidentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Incident::query()->with('property')->orderByDesc('occurred_at');
        if ($status = $request->query('status')) $query->where('status', $status);
        if ($type = $request->query('type')) $query->where('type', $type);
        if ($search = $request->query('search')) $query->where('title', 'like', "%$search%");

        return view('security.incidents.index', ['incidents' => $query->get(), 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        return view('security.incidents.create', ['properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'description' => ['required', 'string'],
            'reported_by' => ['required', 'string', 'max:255'],
            'occurred_at' => ['required', 'date'],
        ]);

        Incident::create(array_merge($data, ['business_id' => $business->id, 'status' => 'open']));
        return redirect()->route('security.incidents.index')->with('status', 'Incident reported.');
    }

    public function show(Incident $incident): View
    {
        $incident->load('property');
        return view('security.incidents.show', ['incident' => $incident, 'navStats' => $this->navigationStats()]);
    }

    public function edit(Incident $incident): View
    {
        return view('security.incidents.edit', ['incident' => $incident, 'properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function update(Request $request, Incident $incident): RedirectResponse
    {
        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'description' => ['required', 'string'],
            'reported_by' => ['required', 'string', 'max:255'],
            'occurred_at' => ['required', 'date'],
            'status' => ['required', 'in:open,investigating,resolved'],
            'resolution_notes' => ['nullable', 'string'],
        ]);
        $incident->update($data);
        return redirect()->route('security.incidents.show', $incident)->with('status', 'Incident updated.');
    }

    public function destroy(Incident $incident): RedirectResponse
    {
        $incident->delete();
        return redirect()->route('security.incidents.index')->with('status', 'Incident deleted.');
    }
}
