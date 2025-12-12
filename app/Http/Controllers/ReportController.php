<?php

namespace App\Http\Controllers;

use App\Models\FinancialLedgerEntry;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $entries = FinancialLedgerEntry::query()
            ->where('business_id', $business->id)
            ->latest('occurred_on')
            ->get();

        $receivables = $entries->where('entry_type', 'receivable');
        $payables = $entries->where('entry_type', 'payable');
        $cashEntries = $entries->where('entry_type', 'cash');

        $totals = [
            'receivables' => $receivables->sum('amount'),
            'payables' => $payables->sum('amount'),
            'cash' => $cashEntries->sum('amount'),
        ];

        $totals['net'] = $totals['receivables'] - $totals['payables'];
        $totals['variance'] = $totals['cash'] - $totals['net'];

        return view('reports.index', [
            'entries' => $entries,
            'receivables' => $receivables,
            'payables' => $payables,
            'cashEntries' => $cashEntries,
            'totals' => $totals,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $data = $request->validate([
            'entry_type' => ['required', 'in:receivable,payable,cash'],
            'category' => ['required', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'occurred_on' => ['nullable', 'date'],
            'highlight' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['business_id'] = $business->id;
        $data['highlight'] = $request->boolean('highlight');

        FinancialLedgerEntry::create($data);

        return redirect()
            ->route('reports.index')
            ->with('status', 'Ledger entry added.');
    }
}
