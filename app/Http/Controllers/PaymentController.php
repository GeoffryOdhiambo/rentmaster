<?php

namespace App\Http\Controllers;

use App\Exports\PaymentsImportTemplateExport;
use App\Imports\PaymentsImport;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ServiceCharge;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Support\BusinessContext;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with(['resident', 'serviceCharge'])
            ->orderByDesc('paid_on')
            ->orderByDesc('created_at')
            ->get();

        $residents = Resident::orderBy('name')->get();
        $charges = ServiceCharge::orderBy('name')->get();
        $openInvoices = Invoice::where('balance', '>', 0)->orderByDesc('issue_date')->get();

        return view('payments.index', [
            'payments' => $payments,
            'residents' => $residents,
            'charges' => $charges,
            'openInvoices' => $openInvoices,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function template(): BinaryFileResponse
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;

        $sampleCharge = ServiceCharge::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->value('name');

        return Excel::download(
            new PaymentsImportTemplateExport(sampleCharge: $sampleCharge),
            'payments-import-template.xlsx',
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'resident_id' => ['required', 'exists:residents,id'],
            'service_charge_id' => ['required', 'exists:service_charges,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'paid_on' => ['nullable', 'date'],
            'reference' => ['nullable', 'string', 'max:255'],
            'method' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'invoice_id' => ['nullable', 'exists:invoices,id'],
        ]);

        if (empty($data['paid_on'])) {
            $data['paid_on'] = now()->toDateString();
        }

        $payment = Payment::create($data);

        if (!empty($data['invoice_id'])) {
            $invoice = $payment->invoice()->with('payments')->first();
            if ($invoice) {
                $paid = $invoice->payments()->sum('amount');
                $invoice->update([
                    'balance' => max(0, $invoice->total - $paid),
                    'status' => $paid >= $invoice->total ? 'paid' : 'partial',
                ]);
            }
        }

        return redirect()
            ->route('payments.index')
            ->with('status', 'Payment recorded.');
    }

    public function import(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'import_file' => 'required|file|mimes:xls,xlsx,csv|max:10240',
        ]);

        $business = BusinessContext::get() ?? auth()->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');

        $import = new PaymentsImport($businessId);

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
            ->route('payments.index')
            ->with('status', sprintf('Payments imported successfully (%d row%s).', $import->importedCount(), $import->importedCount() === 1 ? '' : 's'));
    }
}
