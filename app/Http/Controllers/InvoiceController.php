<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Support\BusinessContext;
use App\Support\Billing\ServiceChargeInvoiceGenerator;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function __construct(protected ServiceChargeInvoiceGenerator $generator)
    {
    }
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;

        $statusOptions = [
            'pending' => 'Pending',
            'closed' => 'Closed',
        ];

        $data = $request->validate([
            'resident_id' => [
                'nullable',
                Rule::exists('residents', 'id')
                    ->when($business, fn ($rule) => $rule->where(fn ($query) => $query->where('business_id', $business->id))),
            ],
            'service_charge_id' => [
                'nullable',
                Rule::exists('service_charges', 'id')
                    ->when($business, fn ($rule) => $rule->where(fn ($query) => $query->where('business_id', $business->id))),
            ],
            'status' => ['nullable', Rule::in(array_keys($statusOptions))],
        ]);

        $residentId = $data['resident_id'] ?? null;
        $serviceChargeId = $data['service_charge_id'] ?? null;
        $selectedResident = null;
        if ($residentId && $business) {
            $selectedResident = Resident::query()
                ->where('business_id', $business->id)
                ->find($residentId);
        }

        $selectedStatus = $request->exists('status')
            ? ($data['status'] ?? null)
            : 'pending';

        $invoices = Invoice::with('resident')
            ->when($residentId, fn ($query) => $query->where('resident_id', $residentId))
            ->when($serviceChargeId, function ($query) use ($serviceChargeId) {
                $query->where(function ($query) use ($serviceChargeId) {
                    $query->where('service_charge_id', $serviceChargeId)
                        ->orWhereHas('items', fn ($items) => $items->where('service_charge_id', $serviceChargeId));
                });
            })
            ->when($selectedStatus, function ($query) use ($selectedStatus) {
                if ($selectedStatus === 'pending') {
                    $query->where('balance', '>', 0);
                    return;
                }

                if ($selectedStatus === 'closed') {
                    $query->where('balance', '<=', 0);
                    return;
                }

                $query->where('status', $selectedStatus);
            })
            ->orderByDesc('issue_date')
            ->orderByDesc('created_at')
            ->get();

        $charges = ServiceCharge::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        return view('invoices.index', [
            'invoices' => $invoices,
            'charges' => $charges,
            'selectedResident' => $selectedResident,
            'selectedChargeId' => $serviceChargeId,
            'statusOptions' => $statusOptions,
            'selectedStatus' => $selectedStatus,
            'showClear' => $request->exists('resident_id') || $request->exists('service_charge_id') || $request->exists('status'),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $residents = Resident::query()
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->get();
        $charges = ServiceCharge::query()
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->get();

        return view('invoices.create', [
            'residents' => $residents,
            'charges' => $charges,
            'navStats' => $this->navigationStats(),
        ]);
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
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.service_charge_id' => [
                'nullable',
                Rule::exists('service_charges', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
        ]);

        $issueDate = $data['issue_date'];
        $data['number'] = $this->generateInvoiceNumber($issueDate, $businessId);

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
        $uniqueChargeIds = $lineItems
            ->pluck('service_charge_id')
            ->filter(fn ($id) => $id !== null && $id !== '')
            ->unique()
            ->values();

        $singleServiceChargeId = null;
        if ($uniqueChargeIds->count() === 1 && $lineItems->every(fn ($item) => ! empty($item['service_charge_id']))) {
            $singleServiceChargeId = (int) $uniqueChargeIds->first();
        }

        $invoice = Invoice::create([
            'business_id' => $businessId,
            'resident_id' => $data['resident_id'],
            'service_charge_id' => $singleServiceChargeId,
            'number' => $data['number'],
            'issue_date' => $issueDate,
            'due_date' => $data['due_date'] ?? null,
            'total' => $totals,
            'balance' => $totals,
            'status' => $totals > 0 ? 'pending' : 'closed',
            'notes' => $data['notes'] ?? null,
        ]);

        $invoice->items()->createMany($lineItems->map(fn ($item) => ['business_id' => $businessId] + $item)->all());

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('status', 'Invoice created.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['resident', 'items.serviceCharge', 'payments']);

        return view('invoices.show', [
            'invoice' => $invoice,
            'charges' => ServiceCharge::query()
                ->when(($business = BusinessContext::get() ?? auth()->user()?->business), fn ($query) => $query->where('business_id', $business->id))
                ->orderBy('name')
                ->get(),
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
            'service_charge_id' => [
                'required',
                Rule::exists('service_charges', 'id')->where(fn ($query) => $query->where('business_id', $business->id)),
            ],
        ]);

        $charge = ServiceCharge::where('business_id', $business->id)->findOrFail($data['service_charge_id']);
        if (! $charge->next_due_date) {
            return back()->withErrors(['generate_invoices' => 'Set a next due date for this service charge before generating invoices.']);
        }

        $issueDate = $charge->next_due_date instanceof Carbon ? $charge->next_due_date->copy() : Carbon::parse($charge->next_due_date);
        $created = $this->generator->generateForCharge($business, $charge);

        if ($created === 0) {
            return redirect()
                ->route('settings.index')
                ->with('status', 'All residents already have invoices for that period and charge.');
        }

        return redirect()
            ->route('settings.index')
            ->with('status', sprintf('Generated %d invoices for %s (%s).', $created, $charge->name, $issueDate->format('d M Y')));
    }

    protected function generateInvoiceNumber(string $issueDate, ?int $businessId = null): string
    {
        $prefix = 'INV-' . date('Ymd', strtotime($issueDate)) . '-';
        $latest = Invoice::query()
            ->when($businessId !== null, fn ($query) => $query->where('business_id', $businessId))
            ->where('number', 'like', $prefix . '%')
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
