<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Resident;
use App\Models\ServiceCharge;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(): View
    {
        $invoices = Invoice::with('resident')
            ->orderByDesc('issue_date')
            ->orderByDesc('created_at')
            ->get();

        return view('invoices.index', [
            'invoices' => $invoices,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        $residents = Resident::orderBy('name')->get();
        $charges = ServiceCharge::orderBy('name')->get();

        return view('invoices.create', [
            'residents' => $residents,
            'charges' => $charges,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'resident_id' => ['required', 'exists:residents,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.service_charge_id' => ['nullable', 'exists:service_charges,id'],
        ]);

        $issueDate = $data['issue_date'];
        $data['number'] = $this->generateInvoiceNumber($issueDate);

        $lineItems = collect($data['items'])->map(function ($item) {
            $quantity = (float) $item['quantity'];
            $unitPrice = (float) $item['unit_price'];

            return [
                'service_charge_id' => $item['service_charge_id'] ?? null,
                'description' => $item['description'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $quantity * $unitPrice,
            ];
        });

        $totals = $lineItems->sum('line_total');

        $invoice = Invoice::create([
            'resident_id' => $data['resident_id'],
            'number' => $data['number'],
            'issue_date' => $issueDate,
            'due_date' => $data['due_date'] ?? null,
            'total' => $totals,
            'balance' => $totals,
            'status' => 'draft',
            'notes' => $data['notes'] ?? null,
        ]);

        $invoice->items()->createMany($lineItems->all());

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('status', 'Invoice created.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['resident', 'items.serviceCharge', 'payments']);

        return view('invoices.show', [
            'invoice' => $invoice,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function print(Invoice $invoice): View
    {
        $invoice->load(['resident', 'items.serviceCharge']);

        return view('invoices.print', [
            'invoice' => $invoice,
            'navStats' => $this->navigationStats(),
        ]);
    }

    protected function generateInvoiceNumber(string $issueDate): string
    {
        $prefix = 'INV-' . date('Ymd', strtotime($issueDate)) . '-';
        $latest = Invoice::where('number', 'like', $prefix . '%')
            ->orderByDesc('number')
            ->value('number');

        $sequence = 1;
        if ($latest) {
            $parts = explode('-', $latest);
            $sequence = (int) end($parts) + 1;
        }

        return $prefix . str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
    }
}
