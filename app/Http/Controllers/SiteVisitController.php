<?php
namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Models\PropertyListing;
use App\Models\SiteVisit;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteVisitController extends Controller
{
    public function index(Request $request): View
    {
        $query = SiteVisit::query()->with(['listing', 'buyer'])->orderByDesc('visit_date');
        if ($status = $request->query('status')) $query->where('status', $status);

        return view('sales.visits.index', ['visits' => $query->get(), 'navStats' => $this->navigationStats()]);
    }

    public function create(): View
    {
        return view('sales.visits.create', [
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
            'listing_id' => ['nullable', 'integer'],
            'buyer_id' => ['nullable', 'integer'],
            'visitor_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email'],
            'visit_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        SiteVisit::create(array_merge($data, ['business_id' => $business->id, 'status' => 'scheduled']));
        return redirect()->route('sales.visits.index')->with('status', 'Site visit scheduled.');
    }

    public function show(SiteVisit $siteVisit): View
    {
        $siteVisit->load(['listing', 'buyer']);
        return view('sales.visits.show', ['visit' => $siteVisit, 'navStats' => $this->navigationStats()]);
    }

    public function edit(SiteVisit $siteVisit): View
    {
        $siteVisit->load(['listing', 'buyer']);
        return view('sales.visits.edit', [
            'visit' => $siteVisit,
            'listings' => PropertyListing::orderBy('title')->get(),
            'buyers' => Buyer::orderBy('name')->get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, SiteVisit $siteVisit): RedirectResponse
    {
        $data = $request->validate([
            'listing_id' => ['nullable', 'integer'],
            'buyer_id' => ['nullable', 'integer'],
            'visitor_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email'],
            'visit_date' => ['required', 'date'],
            'status' => ['required', 'in:scheduled,completed,cancelled'],
            'feedback' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
        $siteVisit->update($data);
        return redirect()->route('sales.visits.show', $siteVisit)->with('status', 'Visit updated.');
    }

    public function destroy(SiteVisit $siteVisit): RedirectResponse
    {
        $siteVisit->delete();
        return redirect()->route('sales.visits.index')->with('status', 'Visit deleted.');
    }
}
