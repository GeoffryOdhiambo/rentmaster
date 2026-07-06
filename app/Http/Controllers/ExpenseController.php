<?php

namespace App\Http\Controllers;

use App\Models\FinancialLedgerEntry;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public const CATEGORIES = [
        'maintenance'   => 'Maintenance',
        'utilities'     => 'Utilities',
        'security'      => 'Security',
        'landscaping'   => 'Landscaping',
        'staff_salary'  => 'Staff Salary',
        'insurance'     => 'Insurance',
        'legal'         => 'Legal & Compliance',
        'marketing'     => 'Marketing',
        'admin'         => 'Admin & Office',
        'repairs'       => 'Repairs',
        'taxes'         => 'Taxes & Levies',
        'other'         => 'Other',
    ];

    public function index(Request $request): View
    {
        $business   = BusinessContext::get();
        $businessId = $business?->id;

        $query = FinancialLedgerEntry::query()
            ->when($businessId, fn ($q) => $q->where('business_id', $businessId))
            ->when($request->query('type'), fn ($q, $t) => $q->where('entry_type', $t))
            ->when($request->query('category'), fn ($q, $c) => $q->where('category', $c))
            ->when($request->query('from'), fn ($q, $d) => $q->where('occurred_on', '>=', $d))
            ->when($request->query('to'), fn ($q, $d) => $q->where('occurred_on', '<=', $d))
            ->latest();

        $entries  = $query->paginate(25)->withQueryString();

        $totals = FinancialLedgerEntry::query()
            ->when($businessId, fn ($q) => $q->where('business_id', $businessId))
            ->selectRaw("entry_type, SUM(amount) as total")
            ->groupBy('entry_type')
            ->pluck('total', 'entry_type');

        return view('expenses.index', [
            'entries'    => $entries,
            'totals'     => $totals,
            'categories' => self::CATEGORIES,
            'navStats'   => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business   = BusinessContext::get();
        $businessId = $business?->id;

        abort_unless($businessId, 403);

        $data = $request->validate([
            'entry_type'  => 'required|in:income,expense',
            'category'    => 'required|string|max:80',
            'reference'   => 'nullable|string|max:100',
            'amount'      => 'required|numeric|min:0',
            'occurred_on' => 'required|date',
            'notes'       => 'nullable|string|max:500',
        ]);

        $data['business_id'] = $businessId;

        FinancialLedgerEntry::create($data);

        return back()->with('success', 'Entry recorded successfully.');
    }

    public function destroy(FinancialLedgerEntry $entry): RedirectResponse
    {
        $businessId = BusinessContext::get()?->id;
        abort_if($businessId && $entry->business_id !== $businessId, 403);

        $entry->delete();

        return back()->with('success', 'Entry deleted.');
    }
}
