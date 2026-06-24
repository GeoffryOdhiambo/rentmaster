<?php
namespace App\Http\Controllers;

use App\Models\PropertyUnit;
use App\Models\UtilityReading;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UtilityReadingController extends Controller
{
    public function index(Request $request): View
    {
        $query = UtilityReading::query()->with('unit.property')->orderByDesc('reading_date');
        if ($type = $request->query('type')) $query->where('utility_type', $type);
        if ($billed = $request->query('billed')) $query->where('billed', $billed === 'yes');

        return view('utilities.index', ['readings' => $query->get(), 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        return view('utilities.create', [
            'units' => PropertyUnit::with('property')->orderBy('unit_number')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'unit_id' => ['required', 'integer'],
            'utility_type' => ['required', 'in:water,electricity,gas'],
            'previous_reading' => ['required', 'numeric', 'min:0'],
            'current_reading' => ['required', 'numeric', 'gte:previous_reading'],
            'reading_date' => ['required', 'date'],
            'rate_per_unit' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $consumed = (float)$data['current_reading'] - (float)$data['previous_reading'];
        $data['amount'] = round($consumed * (float)$data['rate_per_unit'], 2);

        UtilityReading::create(array_merge($data, ['business_id' => $business->id]));
        return redirect()->route('utilities.index')->with('status', 'Utility reading recorded.');
    }

    public function show(UtilityReading $utilityReading): View
    {
        $utilityReading->load('unit.property');
        return view('utilities.show', ['reading' => $utilityReading, 'navStats' => $this->navigationStats()]);
    }

    public function edit(UtilityReading $utilityReading): View
    {
        return view('utilities.edit', [
            'reading' => $utilityReading,
            'units' => PropertyUnit::with('property')->orderBy('unit_number')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, UtilityReading $utilityReading): RedirectResponse
    {
        $data = $request->validate([
            'unit_id' => ['required', 'integer'],
            'utility_type' => ['required', 'in:water,electricity,gas'],
            'previous_reading' => ['required', 'numeric', 'min:0'],
            'current_reading' => ['required', 'numeric', 'gte:previous_reading'],
            'reading_date' => ['required', 'date'],
            'rate_per_unit' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);
        $consumed = (float)$data['current_reading'] - (float)$data['previous_reading'];
        $data['amount'] = round($consumed * (float)$data['rate_per_unit'], 2);
        $utilityReading->update($data);
        return redirect()->route('utilities.show', $utilityReading)->with('status', 'Reading updated.');
    }

    public function destroy(UtilityReading $utilityReading): RedirectResponse
    {
        $utilityReading->delete();
        return redirect()->route('utilities.index')->with('status', 'Reading deleted.');
    }
}
