<?php
namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuyerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Buyer::query()->orderBy('name');
        if ($search = $request->query('search')) $query->where('name', 'like', "%$search%")->orWhere('phone', 'like', "%$search%");

        return view('sales.buyers.index', ['buyers' => $query->get(), 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        return view('sales.buyers.create', ['navStats' => $this->navigationStats()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'type' => ['required', 'in:individual,company'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        Buyer::create(array_merge($data, ['business_id' => $business->id]));
        return redirect()->route('sales.buyers.index')->with('status', 'Buyer/lead added.');
    }

    public function show(Buyer $buyer): View
    {
        $buyer->load(['siteVisits.listing', 'agreements.listing']);
        return view('sales.buyers.show', ['buyer' => $buyer, 'navStats' => $this->navigationStats()]);
    }

    public function edit(Buyer $buyer): View
    {
        return view('sales.buyers.edit', ['buyer' => $buyer, 'navStats' => $this->navigationStats()]);
    }

    public function update(Request $request, Buyer $buyer): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'type' => ['required', 'in:individual,company'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
        $buyer->update($data);
        return redirect()->route('sales.buyers.show', $buyer)->with('status', 'Buyer updated.');
    }

    public function destroy(Buyer $buyer): RedirectResponse
    {
        $buyer->delete();
        return redirect()->route('sales.buyers.index')->with('status', 'Buyer deleted.');
    }
}
