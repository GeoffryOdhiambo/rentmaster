<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\EstateProperty;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $query = Asset::query()->with('property')->orderBy('name');
        if ($cat = $request->query('category')) $query->where('category', $cat);
        if ($cond = $request->query('condition')) $query->where('condition', $cond);
        if ($search = $request->query('search')) $query->where('name', 'like', "%$search%");

        return view('assets.index', [
            'assets' => $query->get(),
            'properties' => EstateProperty::orderBy('name')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        return view('assets.create', ['properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['required', 'string'],
            'warranty_expiry' => ['nullable', 'date'],
            'next_service_date' => ['nullable', 'date'],
            'service_interval_months' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        Asset::create(array_merge($data, ['business_id' => $business->id]));
        return redirect()->route('assets.index')->with('status', 'Asset added.');
    }

    public function show(Asset $asset): View
    {
        $asset->load('property');
        return view('assets.show', ['asset' => $asset, 'navStats' => $this->navigationStats()]);
    }

    public function edit(Asset $asset): View
    {
        return view('assets.edit', ['asset' => $asset, 'properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['required', 'string'],
            'warranty_expiry' => ['nullable', 'date'],
            'next_service_date' => ['nullable', 'date'],
            'service_interval_months' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);
        $asset->update($data);
        return redirect()->route('assets.show', $asset)->with('status', 'Asset updated.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        $asset->delete();
        return redirect()->route('assets.index')->with('status', 'Asset deleted.');
    }
}
