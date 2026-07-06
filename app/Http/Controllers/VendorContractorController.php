<?php

namespace App\Http\Controllers;

use App\Models\VendorContractor;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorContractorController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get();
        $search   = trim((string) $request->query('search'));

        $vendors = VendorContractor::query()
            ->when($business, fn ($q) => $q->where('business_id', $business->id))
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('contact_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%"))
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('vendors.index', compact('vendors'));
    }

    public function create(): View
    {
        return view('vendors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get();

        $data = $request->validate([
            'name'                => 'required|string|max:150',
            'type'                => 'required|in:' . implode(',', array_keys(VendorContractor::TYPES)),
            'contact_name'        => 'nullable|string|max:150',
            'phone'               => 'nullable|string|max:40',
            'email'               => 'nullable|email|max:255',
            'address'             => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'services'            => 'nullable|string|max:1000',
            'contract_notes'      => 'nullable|string|max:2000',
            'contract_start'      => 'nullable|date',
            'contract_end'        => 'nullable|date|after_or_equal:contract_start',
            'contract_value'      => 'nullable|numeric|min:0',
            'status'              => 'required|in:' . implode(',', array_keys(VendorContractor::STATUSES)),
            'rating'              => 'nullable|integer|min:1|max:5',
            'performance_notes'   => 'nullable|string|max:1000',
        ]);

        $data['business_id'] = $business?->id;

        VendorContractor::create($data);

        return redirect()->route('vendors.index')->with('success', 'Vendor/Contractor added successfully.');
    }

    public function show(VendorContractor $vendor): View
    {
        return view('vendors.show', compact('vendor'));
    }

    public function edit(VendorContractor $vendor): View
    {
        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, VendorContractor $vendor): RedirectResponse
    {
        $data = $request->validate([
            'name'                => 'required|string|max:150',
            'type'                => 'required|in:' . implode(',', array_keys(VendorContractor::TYPES)),
            'contact_name'        => 'nullable|string|max:150',
            'phone'               => 'nullable|string|max:40',
            'email'               => 'nullable|email|max:255',
            'address'             => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'services'            => 'nullable|string|max:1000',
            'contract_notes'      => 'nullable|string|max:2000',
            'contract_start'      => 'nullable|date',
            'contract_end'        => 'nullable|date|after_or_equal:contract_start',
            'contract_value'      => 'nullable|numeric|min:0',
            'status'              => 'required|in:' . implode(',', array_keys(VendorContractor::STATUSES)),
            'rating'              => 'nullable|integer|min:1|max:5',
            'performance_notes'   => 'nullable|string|max:1000',
        ]);

        $vendor->update($data);

        return redirect()->route('vendors.show', $vendor)->with('success', 'Vendor updated.');
    }

    public function destroy(VendorContractor $vendor): RedirectResponse
    {
        $vendor->delete();

        return redirect()->route('vendors.index')->with('success', 'Vendor removed.');
    }
}
