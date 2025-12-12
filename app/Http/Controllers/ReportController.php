<?php

namespace App\Http\Controllers;

use App\Models\FinancialLedgerEntry;
use App\Models\Payment;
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

        return view('reports.overview', [
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function financial(Request $request): View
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

        return view('reports.snapshot', [
            'entries' => $entries,
            'receivables' => $receivables,
            'payables' => $payables,
            'cashEntries' => $cashEntries,
            'totals' => $totals,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function monthlyInvoices(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $summary = \App\Models\Invoice::query()
            ->selectRaw('DATE_FORMAT(issue_date, "%Y-%m") as period, COUNT(*) as invoice_count, SUM(total) as total_sum, SUM(balance) as balance_sum')
            ->where('business_id', $business->id)
            ->groupBy('period')
            ->orderByDesc('period')
            ->get();

        return view('reports.monthly-invoices', [
            'summary' => $summary,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function monthlyPayments(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $summary = Payment::query()
            ->selectRaw('DATE_FORMAT(paid_on, "%Y-%m") as period, COUNT(*) as payment_count, SUM(amount) as total_sum')
            ->where('business_id', $business->id)
            ->groupBy('period')
            ->orderByDesc('period')
            ->get();

        return view('reports.monthly-payments', [
            'summary' => $summary,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function residentStatements(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $residents = \App\Models\Resident::query()
            ->where('business_id', $business->id)
            ->with('category')
            ->withSum('invoices as invoices_total', 'total')
            ->withSum('payments as payments_total', 'amount')
            ->orderBy('name')
            ->get()
            ->map(function ($resident) {
                $resident->invoices_total = $resident->invoices_total ?? 0;
                $resident->payments_total = $resident->payments_total ?? 0;
                $resident->balance_total = $resident->invoices_total - $resident->payments_total;
                return $resident;
            });

        return view('reports.resident-statements', [
            'residents' => $residents,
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
            ->route('reports.financial')
            ->with('status', 'Ledger entry added.');
    }
}
