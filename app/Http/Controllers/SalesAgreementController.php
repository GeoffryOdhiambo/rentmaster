<?php
namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Models\PropertyListing;
use App\Models\SalesAgreement;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesAgreementController extends Controller
{
    public function index(): View
    {
        $agreements = SalesAgreement::query()->with(['listing', 'buyer'])->orderByDesc('agreement_date')->get();
        return view('sales.agreements.index', ['agreements' => $agreements, 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        return view('sales.agreements.create', [
            'listings' => PropertyListing::orderBy('title')->get(),
            'buyers' => Buyer::orderBy('name')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'listing_id' => ['required', 'integer'],
            'buyer_id' => ['required', 'integer'],
            'agreed_price' => ['required', 'numeric', 'min:0'],
            'commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'agreement_date' => ['required', 'date'],
            'completion_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $rate = (float)($data['commission_rate'] ?? 0);
        $data['commission_amount'] = round((float)$data['agreed_price'] * $rate / 100, 2);

        SalesAgreement::create(array_merge($data, ['business_id' => $business->id, 'status' => 'draft']));
        return redirect()->route('sales.agreements.index')->with('status', 'Sales agreement created.');
    }

    public function show(SalesAgreement $salesAgreement): View
    {
        $salesAgreement->load(['listing', 'buyer']);
        return view('sales.agreements.show', ['agreement' => $salesAgreement, 'navStats' => $this->navigationStats()]);
    }

    public function edit(SalesAgreement $salesAgreement): View
    {
        return view('sales.agreements.edit', [
            'agreement' => $salesAgreement,
            'listings' => PropertyListing::orderBy('title')->get(),
            'buyers' => Buyer::orderBy('name')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, SalesAgreement $salesAgreement): RedirectResponse
    {
        $data = $request->validate([
            'listing_id' => ['required', 'integer'],
            'buyer_id' => ['required', 'integer'],
            'agreed_price' => ['required', 'numeric', 'min:0'],
            'commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'agreement_date' => ['required', 'date'],
            'completion_date' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,signed,completed,cancelled'],
            'notes' => ['nullable', 'string'],
        ]);
        $rate = (float)($data['commission_rate'] ?? 0);
        $data['commission_amount'] = round((float)$data['agreed_price'] * $rate / 100, 2);
        $salesAgreement->update($data);
        return redirect()->route('sales.agreements.show', $salesAgreement)->with('status', 'Agreement updated.');
    }

    public function destroy(SalesAgreement $salesAgreement): RedirectResponse
    {
        $salesAgreement->delete();
        return redirect()->route('sales.agreements.index')->with('status', 'Agreement deleted.');
    }
}
