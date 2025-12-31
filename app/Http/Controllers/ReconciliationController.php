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
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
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

        return view('reconciliation.index', [
            'pending' => $pending,
            'matched' => $matched,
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
                        $invoice->update([
                            'balance' => max(0, $invoice->total - $paid),
                            'status' => $paid >= $invoice->total ? 'paid' : 'partial',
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
            'import_file' => 'required|file|mimes:xls,xlsx,csv|max:10240',
            'source' => 'nullable|string|max:50',
        ]);

        $source = $data['source'] ?? 'import';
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
}
