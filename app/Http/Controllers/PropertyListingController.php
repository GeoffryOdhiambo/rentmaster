<?php
namespace App\Http\Controllers;

use App\Models\EstateProperty;
use App\Models\PropertyListing;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PropertyListingController extends Controller
{
    public function index(Request $request): View
    {
        $query = PropertyListing::query()->with('property')->orderByDesc('created_at');
        if ($status = $request->query('status')) $query->where('status', $status);
        if ($type = $request->query('listing_type')) $query->where('listing_type', $type);
        if ($search = $request->query('search')) $query->where('title', 'like', "%$search%");

        return view('sales.listings.index', ['listings' => $query->get(), 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        return view('sales.listings.create', ['properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'listing_type' => ['required', 'in:sale,rent'],
            'price' => ['required', 'numeric', 'min:0'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'size_sqm' => ['nullable', 'numeric', 'min:0'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'features' => ['nullable', 'string'],
            'is_published' => ['boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        PropertyListing::create(array_merge($data, ['business_id' => $business->id, 'status' => 'available']));
        return redirect()->route('sales.listings.index')->with('status', 'Listing created.');
    }

    public function show(PropertyListing $propertyListing): View
    {
        $propertyListing->load(['property', 'siteVisits', 'salesAgreements.buyer']);
        return view('sales.listings.show', ['listing' => $propertyListing, 'navStats' => $this->navigationStats()]);
    }

    public function edit(PropertyListing $propertyListing): View
    {
        return view('sales.listings.edit', ['listing' => $propertyListing, 'properties' => EstateProperty::orderBy('name')->get(), 'navStats' => $this->navigationStats()]);
    }

    public function update(Request $request, PropertyListing $propertyListing): RedirectResponse
    {
        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'listing_type' => ['required', 'in:sale,rent'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,reserved,sold,rented'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'size_sqm' => ['nullable', 'numeric', 'min:0'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'features' => ['nullable', 'string'],
            'is_published' => ['boolean'],
        ]);
        $data['is_published'] = $request->boolean('is_published');
        $propertyListing->update($data);
        return redirect()->route('sales.listings.show', $propertyListing)->with('status', 'Listing updated.');
    }

    public function destroy(PropertyListing $propertyListing): RedirectResponse
    {
        $propertyListing->delete();
        return redirect()->route('sales.listings.index')->with('status', 'Listing deleted.');
    }
}
