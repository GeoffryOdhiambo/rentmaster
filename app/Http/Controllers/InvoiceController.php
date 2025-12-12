<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Support\BusinessContext;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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

    public function generateForCharge(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No active workspace selected.');

        $data = $request->validate([
            'year' => ['required', 'integer', 'between:2020,2100'],
            'month' => ['required', 'integer', 'between:1,12'],
            'service_charge_id' => [
                'required',
                Rule::exists('service_charges', 'id')->where(fn ($query) => $query->where('business_id', $business->id)),
            ],
        ]);

        $issueDate = Carbon::create($data['year'], $data['month'], 1, 0, 0, 0, 'UTC');
        $dueDate = (clone $issueDate)->endOfMonth();

        $charge = ServiceCharge::where('business_id', $business->id)->findOrFail($data['service_charge_id']);
        $residents = Resident::where('business_id', $business->id)->orderBy('name')->get();

        if ($residents->isEmpty()) {
            return back()->withErrors(['generate_invoices' => 'No residents available for invoice generation.']);
        }

        $alreadyInvoiced = Invoice::query()
            ->where('business_id', $business->id)
            ->whereYear('issue_date', $issueDate->year)
            ->whereMonth('issue_date', $issueDate->month)
            ->whereHas('items', fn ($items) => $items->where('service_charge_id', $charge->id))
            ->pluck('resident_id')
            ->all();

        $created = 0;

        foreach ($residents as $resident) {
            if (in_array($resident->id, $alreadyInvoiced, true)) {
                continue;
            }

            $number = $this->generateInvoiceNumber($issueDate->toDateString());
            $description = sprintf('%s - %s %s', $charge->name, $issueDate->format('F'), $issueDate->year);
            $amount = (float) $charge->amount;

            $invoice = Invoice::create([
                'business_id' => $business->id,
                'resident_id' => $resident->id,
                'number' => $number,
                'issue_date' => $issueDate,
                'due_date' => $dueDate,
                'total' => $amount,
                'balance' => $amount,
                'status' => 'issued',
                'notes' => $description,
            ]);

            $invoice->items()->create([
                'business_id' => $business->id,
                'service_charge_id' => $charge->id,
                'description' => $description,
                'quantity' => 1,
                'unit_price' => $amount,
                'line_total' => $amount,
            ]);

            $created++;
        }

        if ($created === 0) {
            return redirect()
                ->route('settings.index')
                ->with('status', 'All residents already have invoices for that period and charge.');
        }

        return redirect()
            ->route('settings.index')
            ->with('status', sprintf('Generated %d invoices for %s (%s %d).', $created, $charge->name, $issueDate->format('F'), $issueDate->year));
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
