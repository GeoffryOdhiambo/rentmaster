<?php

namespace App\Http\Controllers;

use App\Exports\ReportTableExport;
use App\Models\Business;
use App\Models\FinancialLedgerEntry;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ResidentCategory;
use App\Models\ServiceCharge;
use App\Support\BusinessContext;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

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

        $filters = $this->validateReportFilters($request, $business);
        $summary = $this->invoiceSummary($business, $filters);
        $options = $this->loadFilterOptions($business);

        return view('reports.monthly-invoices', [
            'summary' => $summary,
            'filters' => $filters,
            'charges' => $options['charges'],
            'categories' => $options['categories'],
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function monthlyPayments(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $filters = $this->validateReportFilters($request, $business);
        $summary = $this->paymentSummary($business, $filters);
        $options = $this->loadFilterOptions($business);

        return view('reports.monthly-payments', [
            'summary' => $summary,
            'filters' => $filters,
            'charges' => $options['charges'],
            'categories' => $options['categories'],
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function residentStatements(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $filters = $this->validateReportFilters($request, $business);
        $residents = $this->residentStatementRows($business, $filters);
        $options = $this->loadFilterOptions($business);

        return view('reports.resident-statements', [
            'residents' => $residents,
            'filters' => $filters,
            'charges' => $options['charges'],
            'categories' => $options['categories'],
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function arrearsAging(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $filters = $this->validateReportFilters($request, $business);
        $aging = $this->arrearsAgingRows($business, $filters);
        $options = $this->loadFilterOptions($business);

        return view('reports.arrears-aging', [
            'rows' => $aging['rows'],
            'totals' => $aging['totals'],
            'filters' => $filters,
            'charges' => $options['charges'],
            'categories' => $options['categories'],
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function exportMonthlyInvoices(Request $request)
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $filters = $this->validateReportFilters($request, $business);
        $summary = $this->invoiceSummary($business, $filters);

        $rows = $summary->map(function ($row) {
            $label = $row->period
                ? Carbon::createFromFormat('Y-m', $row->period)->format('F Y')
                : 'Unspecified';
            return [
                $label,
                (int) $row->invoice_count,
                (float) ($row->total_sum ?? 0),
                (float) ($row->balance_sum ?? 0),
            ];
        })->all();

        $headings = ['Month', 'Invoices', 'Total billed', 'Outstanding balance'];

        return $this->exportTable($request, $headings, $rows, 'invoices-monthly');
    }

    public function exportMonthlyPayments(Request $request)
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $filters = $this->validateReportFilters($request, $business);
        $summary = $this->paymentSummary($business, $filters);

        $rows = $summary->map(function ($row) {
            $label = $row->period
                ? Carbon::createFromFormat('Y-m', $row->period)->format('F Y')
                : 'Unspecified';
            return [
                $label,
                (int) $row->payment_count,
                (float) ($row->total_sum ?? 0),
            ];
        })->all();

        $headings = ['Month', 'Payments', 'Total received'];

        return $this->exportTable($request, $headings, $rows, 'payments-monthly');
    }

    public function exportResidentStatements(Request $request)
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $filters = $this->validateReportFilters($request, $business);
        $residents = $this->residentStatementRows($business, $filters);

        $rows = $residents->map(function ($resident) {
            return [
                $resident->name,
                $resident->plot_number ?? '',
                $resident->category?->name ?? 'Uncategorized',
                (float) $resident->invoices_total,
                (float) $resident->payments_total,
                (float) $resident->balance_total,
            ];
        })->all();

        $headings = ['Resident', 'Plot', 'Category', 'Invoiced', 'Paid', 'Balance'];

        return $this->exportTable($request, $headings, $rows, 'resident-statements');
    }

    public function exportArrearsAging(Request $request)
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403);

        $filters = $this->validateReportFilters($request, $business);
        $aging = $this->arrearsAgingRows($business, $filters);

        $rows = collect($aging['rows'])->map(function ($row) {
            return [
                $row['name'],
                $row['plot'],
                $row['category'],
                (float) $row['current'],
                (float) $row['bucket_0_30'],
                (float) $row['bucket_31_60'],
                (float) $row['bucket_61_90'],
                (float) $row['bucket_90_plus'],
                (float) $row['overdue_total'],
                (float) $row['balance_total'],
            ];
        })->all();

        $headings = ['Resident', 'Plot', 'Category', 'Current', '0-30', '31-60', '61-90', '90+', 'Total overdue', 'Total balance'];

        return $this->exportTable($request, $headings, $rows, 'arrears-aging');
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

    protected function validateReportFilters(Request $request, ?Business $business): array
    {
        $rules = [
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'service_charge_id' => ['nullable', 'integer'],
            'category_id' => ['nullable', 'integer'],
            'overdue_only' => ['nullable', 'boolean'],
        ];

        if ($business) {
            $rules['service_charge_id'][] = Rule::exists('service_charges', 'id')
                ->where(fn ($query) => $query->where('business_id', $business->id));
            $rules['category_id'][] = Rule::exists('resident_categories', 'id')
                ->where(fn ($query) => $query->where('business_id', $business->id));
        }

        $validated = $request->validate($rules);

        $validated['overdue_only'] = $request->boolean('overdue_only');

        return $validated;
    }

    protected function loadFilterOptions(Business $business): array
    {
        return [
            'charges' => ServiceCharge::query()
                ->where('business_id', $business->id)
                ->orderBy('name')
                ->get(),
            'categories' => ResidentCategory::query()
                ->where('business_id', $business->id)
                ->orderBy('name')
                ->get(),
        ];
    }

    protected function invoiceSummary(Business $business, array $filters)
    {
        $serviceChargeId = $filters['service_charge_id'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $start = $filters['start_date'] ?? null;
        $end = $filters['end_date'] ?? null;
        $overdueOnly = (bool) ($filters['overdue_only'] ?? false);

        return \App\Models\Invoice::query()
            ->selectRaw('DATE_FORMAT(issue_date, "%Y-%m") as period, COUNT(*) as invoice_count, SUM(total) as total_sum, SUM(balance) as balance_sum')
            ->where('business_id', $business->id)
            ->when($start, fn ($q) => $q->whereDate('issue_date', '>=', $start))
            ->when($end, fn ($q) => $q->whereDate('issue_date', '<=', $end))
            ->when($serviceChargeId, function ($query) use ($serviceChargeId) {
                $query->where(function ($query) use ($serviceChargeId) {
                    $query->where('service_charge_id', $serviceChargeId)
                        ->orWhereHas('items', fn ($items) => $items->where('service_charge_id', $serviceChargeId));
                });
            })
            ->when($categoryId, fn ($q) => $q->whereHas('resident', fn ($r) => $r->where('resident_category_id', $categoryId)))
            ->when($overdueOnly, fn ($q) => $q->where('balance', '>', 0)->whereDate('due_date', '<', now()->toDateString()))
            ->groupBy('period')
            ->orderByDesc('period')
            ->get();
    }

    protected function paymentSummary(Business $business, array $filters)
    {
        $serviceChargeId = $filters['service_charge_id'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $start = $filters['start_date'] ?? null;
        $end = $filters['end_date'] ?? null;

        return Payment::query()
            ->selectRaw('DATE_FORMAT(paid_on, "%Y-%m") as period, COUNT(*) as payment_count, SUM(amount) as total_sum')
            ->where('business_id', $business->id)
            ->when($start, fn ($q) => $q->whereDate('paid_on', '>=', $start))
            ->when($end, fn ($q) => $q->whereDate('paid_on', '<=', $end))
            ->when($serviceChargeId, fn ($q) => $q->where('service_charge_id', $serviceChargeId))
            ->when($categoryId, fn ($q) => $q->whereHas('resident', fn ($r) => $r->where('resident_category_id', $categoryId)))
            ->groupBy('period')
            ->orderByDesc('period')
            ->get();
    }

    protected function residentStatementRows(Business $business, array $filters)
    {
        $serviceChargeId = $filters['service_charge_id'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $start = $filters['start_date'] ?? null;
        $end = $filters['end_date'] ?? null;
        $overdueOnly = (bool) ($filters['overdue_only'] ?? false);

        $invoiceScope = function ($query) use ($business, $serviceChargeId, $start, $end, $overdueOnly) {
            $query->where('business_id', $business->id)
                ->when($start, fn ($q) => $q->whereDate('issue_date', '>=', $start))
                ->when($end, fn ($q) => $q->whereDate('issue_date', '<=', $end))
                ->when($serviceChargeId, function ($query) use ($serviceChargeId) {
                    $query->where(function ($query) use ($serviceChargeId) {
                        $query->where('service_charge_id', $serviceChargeId)
                            ->orWhereHas('items', fn ($items) => $items->where('service_charge_id', $serviceChargeId));
                    });
                })
                ->when($overdueOnly, fn ($q) => $q->where('balance', '>', 0)->whereDate('due_date', '<', now()->toDateString()));
        };

        $paymentScope = function ($query) use ($business, $serviceChargeId, $start, $end) {
            $query->where('business_id', $business->id)
                ->when($start, fn ($q) => $q->whereDate('paid_on', '>=', $start))
                ->when($end, fn ($q) => $q->whereDate('paid_on', '<=', $end))
                ->when($serviceChargeId, fn ($q) => $q->where('service_charge_id', $serviceChargeId));
        };

        $residents = Resident::query()
            ->where('business_id', $business->id)
            ->when($categoryId, fn ($q) => $q->where('resident_category_id', $categoryId))
            ->with('category')
            ->withSum(['invoices as invoices_total' => $invoiceScope], 'total')
            ->withSum(['payments as payments_total' => $paymentScope], 'amount')
            ->orderBy('name')
            ->get()
            ->map(function ($resident) {
                $resident->invoices_total = $resident->invoices_total ?? 0;
                $resident->payments_total = $resident->payments_total ?? 0;
                $resident->balance_total = $resident->invoices_total - $resident->payments_total;
                return $resident;
            });

        if ($overdueOnly) {
            $residents = $residents->filter(fn ($resident) => (float) $resident->balance_total > 0)->values();
        }

        return $residents;
    }

    /**
     * @return array{rows:array<int, array<string, mixed>>, totals:array<string, float>}
     */
    protected function arrearsAgingRows(Business $business, array $filters): array
    {
        $serviceChargeId = $filters['service_charge_id'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $start = $filters['start_date'] ?? null;
        $end = $filters['end_date'] ?? null;
        $overdueOnly = (bool) ($filters['overdue_only'] ?? false);

        $today = Carbon::today();

        $invoices = \App\Models\Invoice::query()
            ->with(['resident.category', 'items.serviceCharge', 'serviceCharge'])
            ->where('business_id', $business->id)
            ->where('balance', '>', 0)
            ->when($start, fn ($q) => $q->whereDate('issue_date', '>=', $start))
            ->when($end, fn ($q) => $q->whereDate('issue_date', '<=', $end))
            ->when($serviceChargeId, function ($query) use ($serviceChargeId) {
                $query->where(function ($query) use ($serviceChargeId) {
                    $query->where('service_charge_id', $serviceChargeId)
                        ->orWhereHas('items', fn ($items) => $items->where('service_charge_id', $serviceChargeId));
                });
            })
            ->when($categoryId, fn ($q) => $q->whereHas('resident', fn ($r) => $r->where('resident_category_id', $categoryId)))
            ->orderBy('resident_id')
            ->get();

        $rows = [];
        $totals = [
            'current' => 0.0,
            'bucket_0_30' => 0.0,
            'bucket_31_60' => 0.0,
            'bucket_61_90' => 0.0,
            'bucket_90_plus' => 0.0,
            'overdue_total' => 0.0,
            'balance_total' => 0.0,
        ];

        foreach ($invoices as $invoice) {
            $resident = $invoice->resident;
            if (! $resident) {
                continue;
            }

            $residentId = $resident->id;
            if (! isset($rows[$residentId])) {
                $rows[$residentId] = [
                    'resident_id' => $residentId,
                    'name' => $resident->name,
                    'plot' => $resident->plot_number ?? 'N/A',
                    'category' => $resident->category?->name ?? 'Uncategorized',
                    'current' => 0.0,
                    'bucket_0_30' => 0.0,
                    'bucket_31_60' => 0.0,
                    'bucket_61_90' => 0.0,
                    'bucket_90_plus' => 0.0,
                ];
            }

            $balance = (float) $invoice->balance;
            if ($balance <= 0) {
                continue;
            }

            $dueDate = $invoice->due_date ?? $invoice->issue_date;
            if (! $dueDate || $dueDate->greaterThanOrEqualTo($today)) {
                $rows[$residentId]['current'] += $balance;
                continue;
            }

            $daysOverdue = $dueDate->diffInDays($today);
            if ($daysOverdue <= 30) {
                $rows[$residentId]['bucket_0_30'] += $balance;
            } elseif ($daysOverdue <= 60) {
                $rows[$residentId]['bucket_31_60'] += $balance;
            } elseif ($daysOverdue <= 90) {
                $rows[$residentId]['bucket_61_90'] += $balance;
            } else {
                $rows[$residentId]['bucket_90_plus'] += $balance;
            }
        }

        $rows = collect($rows)->map(function ($row) {
            $row['overdue_total'] = (float) $row['bucket_0_30']
                + (float) $row['bucket_31_60']
                + (float) $row['bucket_61_90']
                + (float) $row['bucket_90_plus'];
            $row['balance_total'] = (float) $row['current'] + (float) $row['overdue_total'];
            return $row;
        });

        if ($overdueOnly) {
            $rows = $rows->filter(fn ($row) => (float) $row['overdue_total'] > 0);
        }

        $rows = $rows->sortByDesc('overdue_total')->values()->all();

        foreach ($rows as $row) {
            $totals['current'] += (float) $row['current'];
            $totals['bucket_0_30'] += (float) $row['bucket_0_30'];
            $totals['bucket_31_60'] += (float) $row['bucket_31_60'];
            $totals['bucket_61_90'] += (float) $row['bucket_61_90'];
            $totals['bucket_90_plus'] += (float) $row['bucket_90_plus'];
            $totals['overdue_total'] += (float) $row['overdue_total'];
            $totals['balance_total'] += (float) $row['balance_total'];
        }

        return ['rows' => $rows, 'totals' => $totals];
    }

    protected function exportTable(Request $request, array $headings, array $rows, string $baseName)
    {
        $format = strtolower((string) $request->query('format', 'xlsx'));
        $format = in_array($format, ['csv', 'xlsx'], true) ? $format : 'xlsx';
        $writerType = $format === 'csv' ? ExcelWriter::CSV : ExcelWriter::XLSX;

        return Excel::download(
            new ReportTableExport($headings, $rows),
            $baseName . '.' . $format,
            $writerType,
        );
    }
}
