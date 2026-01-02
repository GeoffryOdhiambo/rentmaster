<?php

namespace App\Http\Controllers;

use App\Exports\ReconciliationsImportTemplateExport;
use App\Imports\ReconciliationsImport;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Reconciliation;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Validation\Rule;

class ReconciliationController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $pending = Reconciliation::query()
            ->where('business_id', $business->id)
            ->where('status', Reconciliation::STATUS_PENDING)
            ->latest()
            ->limit(200)
            ->get();

        $matched = Reconciliation::query()
            ->where('business_id', $business->id)
            ->where('status', Reconciliation::STATUS_MATCHED)
            ->latest('processed_at')
            ->limit(50)
            ->get();

        $ignored = Reconciliation::query()
            ->where('business_id', $business->id)
            ->where('status', Reconciliation::STATUS_IGNORED)
            ->latest('processed_at')
            ->limit(25)
            ->get();

        $failed = Reconciliation::query()
            ->where('business_id', $business->id)
            ->where('status', Reconciliation::STATUS_FAILED)
            ->latest('processed_at')
            ->limit(25)
            ->get();

        $statusCounts = Reconciliation::query()
            ->where('business_id', $business->id)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusSummary = [
            'pending' => (int) ($statusCounts[Reconciliation::STATUS_PENDING] ?? 0),
            'matched' => (int) ($statusCounts[Reconciliation::STATUS_MATCHED] ?? 0),
            'ignored' => (int) ($statusCounts[Reconciliation::STATUS_IGNORED] ?? 0),
            'failed' => (int) ($statusCounts[Reconciliation::STATUS_FAILED] ?? 0),
            'total' => (int) $statusCounts->sum(),
        ];

        return view('reconciliation.index', [
            'pending' => $pending,
            'matched' => $matched,
            'ignored' => $ignored,
            'failed' => $failed,
            'statusSummary' => $statusSummary,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function template(Request $request): BinaryFileResponse
    {
        return Excel::download(new ReconciliationsImportTemplateExport(), 'reconciliation-import-template.xlsx');
    }

    public function show(Request $request, Reconciliation $reconciliation): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');
        abort_unless((int) $reconciliation->business_id === (int) $businessId, 403);

        $reconciliation->loadMissing(['payment', 'matchedResident', 'matchedInvoice', 'matchedServiceCharge']);

        $residents = Resident::query()
            ->where('business_id', $businessId)
            ->orderBy('name')
            ->limit(500)
            ->get();

        $charges = ServiceCharge::query()
            ->where('business_id', $businessId)
            ->orderBy('name')
            ->get();

        $openInvoices = Invoice::query()
            ->where('business_id', $businessId)
            ->where('balance', '>', 0)
            ->orderByDesc('issue_date')
            ->limit(250)
            ->get();

        $suggestedResidentId = null;
        if ($reconciliation->plot_number) {
            $suggestedResidentId = Resident::query()
                ->withoutGlobalScopes()
                ->where('business_id', $businessId)
                ->where('plot_number', $reconciliation->plot_number)
                ->value('id');
        }

        return view('reconciliation.show', [
            'reconciliation' => $reconciliation,
            'residents' => $residents,
            'charges' => $charges,
            'openInvoices' => $openInvoices,
            'suggestedResidentId' => $suggestedResidentId,
            'defaultChargeId' => $business->mpesa_default_service_charge_id,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function match(Request $request, Reconciliation $reconciliation): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');
        abort_unless((int) $reconciliation->business_id === (int) $businessId, 403);

        if ($reconciliation->status !== Reconciliation::STATUS_PENDING) {
            return back()->withErrors(['match' => 'Only pending rows can be matched.']);
        }

        $data = $request->validate([
            'resident_id' => [
                'required',
                Rule::exists('residents', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
            'service_charge_id' => [
                'required',
                Rule::exists('service_charges', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
            'invoice_id' => [
                'nullable',
                Rule::exists('invoices', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
            'paid_on' => ['nullable', 'date'],
            'reference' => ['nullable', 'string', 'max:255'],
            'method' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $paidOn = $data['paid_on'] ?? $reconciliation->occurred_on?->toDateString() ?? now()->toDateString();
        $reference = $data['reference'] ?? $reconciliation->reference ?? $reconciliation->plot_number;
        $method = $data['method'] ?? 'Reconciliation';
        $notes = $data['notes'] ?? ('Reconciled from ' . ($reconciliation->source ?? 'import'));

        try {
            DB::transaction(function () use ($reconciliation, $businessId, $data, $paidOn, $reference, $method, $notes): void {
                $row = Reconciliation::query()
                    ->withoutGlobalScopes()
                    ->where('business_id', $businessId)
                    ->lockForUpdate()
                    ->find($reconciliation->id);

                if (! $row || $row->status !== Reconciliation::STATUS_PENDING) {
                    return;
                }

                $invoiceId = $data['invoice_id'] ?? null;

                if ($invoiceId) {
                    $invoice = Invoice::query()
                        ->withoutGlobalScopes()
                        ->where('business_id', $businessId)
                        ->find($invoiceId);

                    if ($invoice && (int) $invoice->resident_id !== (int) $data['resident_id']) {
                        throw new \RuntimeException('Selected invoice does not belong to the selected resident.');
                    }
                }

                $payment = Payment::create([
                    'business_id' => $businessId,
                    'resident_id' => (int) $data['resident_id'],
                    'service_charge_id' => (int) $data['service_charge_id'],
                    'amount' => (float) $row->amount,
                    'paid_on' => $paidOn,
                    'reference' => $reference,
                    'method' => $method,
                    'notes' => $notes,
                    'invoice_id' => $invoiceId,
                    'reconciliation_id' => $row->id,
                ]);

                $row->update([
                    'payment_id' => $payment->id,
                    'status' => Reconciliation::STATUS_MATCHED,
                    'matched_resident_id' => (int) $data['resident_id'],
                    'matched_service_charge_id' => (int) $data['service_charge_id'],
                    'matched_invoice_id' => $invoiceId,
                    'processed_at' => now(),
                ]);

                if ($invoiceId) {
                    $invoice = $payment->invoice()->with('payments')->first();
                    if ($invoice) {
                        $paid = $invoice->payments()->sum('amount');
                        $newBalance = max(0, (float) $invoice->total - (float) $paid);
                        $invoice->update([
                            'balance' => $newBalance,
                            'status' => $newBalance <= 0 ? 'closed' : 'pending',
                        ]);
                    }
                }
            });
        } catch (\Throwable $exception) {
            return back()->withErrors(['match' => $exception->getMessage()])->withInput();
        }

        return redirect()
            ->route('reconciliation.show', $reconciliation)
            ->with('status', 'Reconciliation row matched and payment created.');
    }

    public function ignore(Request $request, Reconciliation $reconciliation): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');
        abort_unless((int) $reconciliation->business_id === (int) $businessId, 403);

        if ($reconciliation->status !== Reconciliation::STATUS_PENDING) {
            return back()->withErrors(['ignore' => 'Only pending rows can be ignored.']);
        }

        $reconciliation->update([
            'status' => Reconciliation::STATUS_IGNORED,
            'processed_at' => now(),
        ]);

        return redirect()
            ->route('reconciliation.index')
            ->with('status', 'Reconciliation row ignored.');
    }

    public function import(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'import_file' => 'nullable|file|mimes:xls,xlsx,csv,txt|max:10240',
            'temp_file' => 'nullable|string|max:2048',
            'source' => 'nullable|string|max:50',
            'mapping' => 'nullable|array',
            'mapping.amount' => 'nullable|string|max:255',
            'mapping.date' => 'nullable|string|max:255',
            'mapping.reference' => 'nullable|string|max:255',
            'mapping.name' => 'nullable|string|max:255',
            'mapping.plot_number' => 'nullable|string|max:255',
        ]);

        if (empty($data['import_file']) && empty($data['temp_file'])) {
            return back()->withErrors(['import_file' => 'Please upload a file or load columns first.'])->withInput();
        }

        $source = $data['source'] ?? 'import';
        $mapping = $this->normalizeColumnMapping($data['mapping'] ?? []);

        if ($mapping !== []) {
            try {
                if (! empty($data['import_file'])) {
                    $rows = $this->readSpreadsheetFromPath($data['import_file']->getRealPath());
                } else {
                    if (! Storage::exists($data['temp_file'])) {
                        return back()->withErrors(['import_file' => 'Temporary file not found. Please load columns again.'])->withInput();
                    }
                    $rows = $this->readSpreadsheetFromPath(Storage::path($data['temp_file']));
                }
                $imported = $this->importMappedRows($business->id, $source, $rows, $mapping);
            } catch (\Throwable $exception) {
                return back()
                    ->withErrors(['import_file' => 'Import failed: ' . $exception->getMessage()])
                    ->withInput();
            } finally {
                if (! empty($data['temp_file'])) {
                    Storage::delete($data['temp_file']);
                }
            }

            return redirect()
                ->route('reconciliation.index')
                ->with('status', sprintf('Reconciliation rows imported (%d row%s).', $imported, $imported === 1 ? '' : 's'));
        }

        if (empty($data['import_file'])) {
            return back()->withErrors(['import_file' => 'Upload a file (template headers) or use import mapping for statement files.'])->withInput();
        }

        $import = new ReconciliationsImport($business->id, $source);

        try {
            DB::transaction(function () use ($import, $data): void {
                Excel::import($import, $data['import_file']);
            });
        } catch (\Throwable $exception) {
            return back()
                ->withErrors(['import_file' => 'Import failed: ' . $exception->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('reconciliation.index')
            ->with('status', sprintf('Reconciliation rows imported (%d row%s).', $import->importedCount(), $import->importedCount() === 1 ? '' : 's'));
    }

    public function autoMatch(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $validated = $request->validate([
            'limit' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $limit = (int) ($validated['limit'] ?? 200);

        Artisan::call('reconciliation:auto-match', [
            '--business_id' => $business->id,
            '--limit' => $limit,
        ]);

        return redirect()
            ->route('reconciliation.index')
            ->with('status', 'Auto-match completed.');
    }

    public function showImportMapping(Request $request): View
    {
        return view('reconciliation.import-mapping', [
            'headers' => [],
            'loadedFileName' => null,
            'storedPath' => null,
            'mapping' => [],
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function previewImportMapping(Request $request): View
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls', 'max:10240'],
            'existing_temp_file' => ['nullable', 'string'],
        ]);

        $existing = $request->input('existing_temp_file');
        if (is_string($existing) && $existing !== '') {
            Storage::delete($existing);
        }

        $storedPath = $request->file('file')->store('tmp/reconciliation-imports');
        $rows = $this->readSpreadsheetFromPath(Storage::path($storedPath));
        $headers = $this->extractHeaderLabels($rows[0] ?? []);

        return view('reconciliation.import-mapping', [
            'headers' => $headers,
            'loadedFileName' => $request->file('file')->getClientOriginalName(),
            'storedPath' => $storedPath,
            'mapping' => [],
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function bulkStatus(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');

        $data = $request->validate([
            'reconciliation_ids' => ['required', 'array', 'min:1'],
            'reconciliation_ids.*' => ['integer', 'min:1'],
            'status' => ['required', 'string', Rule::in([Reconciliation::STATUS_PENDING, Reconciliation::STATUS_IGNORED, Reconciliation::STATUS_FAILED])],
        ]);

        $ids = array_values(array_unique(array_map('intval', $data['reconciliation_ids'])));
        $status = $data['status'];

        DB::transaction(function () use ($businessId, $ids, $status): void {
            $query = Reconciliation::query()
                ->withoutGlobalScopes()
                ->where('business_id', $businessId)
                ->whereIn('id', $ids);

            if ($status === Reconciliation::STATUS_PENDING) {
                $query->whereNull('payment_id');
            }

            $query->update([
                'status' => $status,
                'processed_at' => in_array($status, [Reconciliation::STATUS_IGNORED, Reconciliation::STATUS_FAILED], true) ? now() : null,
            ]);
        });

        return redirect()
            ->route('reconciliation.index')
            ->with('status', 'Reconciliation rows updated.');
    }

    public function update(Request $request, Reconciliation $reconciliation): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');
        abort_unless((int) $reconciliation->business_id === (int) $businessId, 403);

        if ($reconciliation->status !== Reconciliation::STATUS_PENDING || $reconciliation->payment_id) {
            return back()->withErrors(['update' => 'Only pending rows without payments can be edited.']);
        }

        $data = $request->validate([
            'source' => ['nullable', 'string', 'max:50'],
            'occurred_on' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'reference' => ['nullable', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
            'plot_number' => ['nullable', 'string', 'max:255'],
        ]);

        $reconciliation->update([
            'source' => $data['source'] ?? $reconciliation->source,
            'occurred_on' => $data['occurred_on'] ?? $reconciliation->occurred_on,
            'amount' => $data['amount'],
            'reference' => $data['reference'] ?? null,
            'name' => $data['name'] ?? null,
            'plot_number' => $data['plot_number'] ?? null,
        ]);

        return back()->with('status', 'Reconciliation row updated.');
    }

    public function unmatch(Request $request, Reconciliation $reconciliation): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');
        abort_unless((int) $reconciliation->business_id === (int) $businessId, 403);

        if ($reconciliation->status !== Reconciliation::STATUS_MATCHED || ! $reconciliation->payment_id) {
            return back()->withErrors(['unmatch' => 'Only matched rows can be unmatched.']);
        }

        DB::transaction(function () use ($reconciliation, $businessId): void {
            $row = Reconciliation::query()
                ->withoutGlobalScopes()
                ->where('business_id', $businessId)
                ->lockForUpdate()
                ->find($reconciliation->id);

            if (! $row || $row->status !== Reconciliation::STATUS_MATCHED || ! $row->payment_id) {
                return;
            }

            $payment = Payment::query()
                ->withoutGlobalScopes()
                ->where('business_id', $businessId)
                ->whereKey($row->payment_id)
                ->first();

            $invoiceId = $payment?->invoice_id;

            if ($payment && (int) $payment->reconciliation_id === (int) $row->id) {
                $payment->delete();
            }

            $row->update([
                'payment_id' => null,
                'status' => Reconciliation::STATUS_PENDING,
                'matched_resident_id' => null,
                'matched_invoice_id' => null,
                'matched_service_charge_id' => null,
                'processed_at' => null,
            ]);

            if ($invoiceId) {
                $invoice = Invoice::query()
                    ->withoutGlobalScopes()
                    ->where('business_id', $businessId)
                    ->find($invoiceId);

                if ($invoice) {
                    $paid = Payment::query()
                        ->withoutGlobalScopes()
                        ->where('business_id', $businessId)
                        ->where('invoice_id', $invoiceId)
                        ->sum('amount');

                    $invoice->update([
                        'balance' => ($newBalance = max(0, (float) $invoice->total - (float) $paid)),
                        'status' => $newBalance <= 0 ? 'closed' : 'pending',
                    ]);
                }
            }
        });

        return back()->with('status', 'Reconciliation row unmatched.');
    }

    protected function normalizeColumnMapping(array $mapping): array
    {
        $normalized = [];
        foreach (['date', 'amount', 'reference', 'name', 'plot_number'] as $key) {
            $value = $mapping[$key] ?? null;
            if (! is_string($value)) {
                continue;
            }
            $value = trim($value);
            if ($value === '') {
                continue;
            }
            $normalized[$key] = $value;
        }

        if (! isset($normalized['amount'])) {
            return [];
        }

        return $normalized;
    }

    protected function readSpreadsheetFromPath(string $path): array
    {
        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();

        return $sheet->toArray(null, true, true, false);
    }

    protected function extractHeaderLabels(array $row): array
    {
        $headers = [];
        foreach ($row as $value) {
            $label = is_string($value) ? trim($value) : (filled($value) ? (string) $value : '');
            if ($label === '') {
                continue;
            }
            $headers[] = $label;
        }

        $headers = array_values(array_unique($headers));
        sort($headers);

        return $headers;
    }

    protected function importMappedRows(int $businessId, string $source, array $rows, array $mapping): int
    {
        if (count($rows) <= 1) {
            return 0;
        }

        $headerRow = $rows[0] ?? [];
        $headerIndex = $this->headerIndexMap($headerRow);

        $imported = 0;

        DB::transaction(function () use ($businessId, $source, $rows, $mapping, $headerIndex, &$imported): void {
            foreach (array_slice($rows, 1) as $idx => $row) {
                $rowNumber = $idx + 2;

                $amountValue = $this->cellValue($row, $headerIndex, $mapping['amount']);
                $amount = $this->numericValue($amountValue);
                if ($amount === null) {
                    throw new \RuntimeException("Row {$rowNumber}: amount is required.");
                }
                if ($amount < 0) {
                    throw new \RuntimeException("Row {$rowNumber}: amount must be at least 0.");
                }

                $dateValue = isset($mapping['date']) ? $this->cellValue($row, $headerIndex, $mapping['date']) : null;
                $occurredOn = $this->dateValue($dateValue);
                if (filled($dateValue) && ! filled($occurredOn)) {
                    throw new \RuntimeException("Row {$rowNumber}: date is not a valid date.");
                }

                $reference = isset($mapping['reference']) ? $this->stringValue($this->cellValue($row, $headerIndex, $mapping['reference'])) : null;
                $name = isset($mapping['name']) ? $this->stringValue($this->cellValue($row, $headerIndex, $mapping['name'])) : null;
                $plotNumber = isset($mapping['plot_number']) ? $this->stringValue($this->cellValue($row, $headerIndex, $mapping['plot_number'])) : null;

                $raw = [];
                foreach ($headerIndex as $normalized => $index) {
                    $raw[$normalized] = $row[$index] ?? null;
                }

                Reconciliation::query()
                    ->withoutGlobalScopes()
                    ->create([
                        'business_id' => $businessId,
                        'source' => $source,
                        'status' => Reconciliation::STATUS_PENDING,
                        'occurred_on' => $occurredOn,
                        'amount' => $amount,
                        'name' => $name,
                        'reference' => $reference,
                        'plot_number' => $plotNumber,
                        'raw' => array_merge($raw, ['_mapping' => $mapping]),
                    ]);

                $imported++;
            }
        });

        return $imported;
    }

    protected function headerIndexMap(array $headerRow): array
    {
        $map = [];
        foreach ($headerRow as $index => $label) {
            $label = is_string($label) ? trim($label) : (filled($label) ? (string) $label : '');
            if ($label === '') {
                continue;
            }
            $normalized = Str::of($label)->trim()->lower()->squish()->value();
            if ($normalized === '') {
                continue;
            }
            $map[$normalized] = $index;
        }

        return $map;
    }

    protected function cellValue(array $row, array $headerIndex, string $headerLabel): mixed
    {
        $key = Str::of($headerLabel)->trim()->lower()->squish()->value();
        $idx = $headerIndex[$key] ?? null;
        if ($idx === null) {
            return null;
        }

        return $row[$idx] ?? null;
    }

    protected function numericValue(mixed $value): ?float
    {
        if (! filled($value)) {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $normalized = preg_replace('/[^\d\.\-]/', '', (string) $value);

        if (! filled($normalized)) {
            return null;
        }

        return (float) $normalized;
    }

    protected function dateValue(mixed $value): ?string
    {
        if (! filled($value)) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value)->toDateString();
        }

        if (is_numeric($value)) {
            try {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->toDateString();
            } catch (\Throwable) {
                return null;
            }
        }

        try {
            return Carbon::parse((string) $value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    protected function stringValue(mixed $value): ?string
    {
        if (! is_string($value)) {
            $value = filled($value) ? (string) $value : null;
        }

        $trimmed = is_string($value) ? trim($value) : null;

        return filled($trimmed) ? Str::of($trimmed)->squish()->value() : null;
    }
}
