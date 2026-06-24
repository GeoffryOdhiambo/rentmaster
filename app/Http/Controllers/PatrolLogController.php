<?php
namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\PatrolLog;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatrolLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = PatrolLog::query()->with('property')->orderByDesc('patrol_start');
        if ($search = $request->query('search')) $query->where('guard_name', 'like', "%$search%");

        return view('security.patrols.index', ['patrols' => $query->get(), 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        return view('security.patrols.create', ['properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'guard_name' => ['required', 'string', 'max:255'],
            'patrol_start' => ['required', 'date'],
            'patrol_end' => ['nullable', 'date', 'after_or_equal:patrol_start'],
            'route_covered' => ['nullable', 'string', 'max:255'],
            'observations' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        PatrolLog::create(array_merge($data, ['business_id' => $business->id]));
        return redirect()->route('security.patrols.index')->with('status', 'Patrol log saved.');
    }

    public function show(PatrolLog $patrolLog): View
    {
        $patrolLog->load('property');
        return view('security.patrols.show', ['patrol' => $patrolLog, 'navStats' => $this->navigationStats()]);
    }

    public function edit(PatrolLog $patrolLog): View
    {
        return view('security.patrols.edit', ['patrol' => $patrolLog, 'properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function update(Request $request, PatrolLog $patrolLog): RedirectResponse
    {
        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'guard_name' => ['required', 'string', 'max:255'],
            'patrol_start' => ['required', 'date'],
            'patrol_end' => ['nullable', 'date', 'after_or_equal:patrol_start'],
            'route_covered' => ['nullable', 'string', 'max:255'],
            'observations' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
        $patrolLog->update($data);
        return redirect()->route('security.patrols.show', $patrolLog)->with('status', 'Patrol log updated.');
    }

    public function destroy(PatrolLog $patrolLog): RedirectResponse
    {
        $patrolLog->delete();
        return redirect()->route('security.patrols.index')->with('status', 'Patrol log deleted.');
    }
}
