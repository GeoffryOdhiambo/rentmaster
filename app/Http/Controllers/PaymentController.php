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
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index(): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;

        $payments = Payment::with(['resident', 'serviceCharge'])
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderByDesc('paid_on')
            ->orderByDesc('created_at')
            ->get();

        $residents = Resident::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->get();
        $charges = ServiceCharge::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->get();
        $openInvoices = Invoice::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->where('balance', '>', 0)
            ->orderByDesc('issue_date')
            ->get();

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
        $business = BusinessContext::get() ?? $request->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');

        $data = $request->validate([
            'resident_id' => [
                'required',
                Rule::exists('residents', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
            'service_charge_id' => [
                'required',
                Rule::exists('service_charges', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
            'amount' => ['required', 'numeric', 'min:0'],
            'paid_on' => ['nullable', 'date'],
            'reference' => ['nullable', 'string', 'max:255'],
            'method' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'invoice_id' => [
                'nullable',
                Rule::exists('invoices', 'id')->where(fn ($query) => $query->where('business_id', $businessId)->where('status', '!=', 'closed')),
            ],
            'redirect_to' => ['nullable', 'string', 'max:2048'],
        ]);

        if (empty($data['paid_on'])) {
            $data['paid_on'] = now()->toDateString();
        }

        $redirectTo = $data['redirect_to'] ?? null;
        unset($data['redirect_to']);

        $payment = Payment::create($data);

        if (! empty($data['invoice_id'])) {
            $invoice = $payment->invoice()->with('payments')->first();
            if ($invoice) {
                abort_unless((string) $invoice->status !== 'closed', 422, 'Invoice is closed.');
                abort_unless((int) $invoice->resident_id === (int) $payment->resident_id, 422, 'Payment resident does not match the invoice resident.');
                $paid = $invoice->payments()->sum('amount');
                $newBalance = max(0, (float) $invoice->total - (float) $paid);
                $invoice->update([
                    'balance' => $newBalance,
                    'status' => $newBalance <= 0 ? 'closed' : 'pending',
                ]);
            }
        }

        if (is_string($redirectTo) && $redirectTo !== '') {
            $requestHost = $request->getHost();
            $redirectHost = parse_url($redirectTo, PHP_URL_HOST);

            if ($redirectHost === null && str_starts_with($redirectTo, '/')) {
                return redirect($redirectTo)->with('status', 'Payment recorded.');
            }

            if ($redirectHost !== null && $requestHost !== '' && strcasecmp($redirectHost, $requestHost) === 0) {
                return redirect()->to($redirectTo)->with('status', 'Payment recorded.');
            }
        }

        return redirect()->route('payments.index')->with('status', 'Payment recorded.');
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
