<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\EstateProperty;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Models\UtilityReading;
use App\Support\BusinessContext;
use App\Support\CommunicationService;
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

        $pendingCount = Invoice::query()
            ->when($business, fn ($query) => $query->where('business_id', $business->id))
            ->when($residentId, fn ($query) => $query->where('resident_id', $residentId))
            ->when($serviceChargeId, function ($query) use ($serviceChargeId) {
                $query->where(function ($query) use ($serviceChargeId) {
                    $query->where('service_charge_id', $serviceChargeId)
                        ->orWhereHas('items', fn ($items) => $items->where('service_charge_id', $serviceChargeId));
                });
            })
            ->where('balance', '>', 0)
            ->count();

        return view('invoices.index', [
            'invoices' => $invoices,
            'charges' => $charges,
            'selectedResident' => $selectedResident,
            'selectedChargeId' => $serviceChargeId,
            'statusOptions' => $statusOptions,
            'selectedStatus' => $selectedStatus,
            'showClear' => $request->exists('resident_id') || $request->exists('service_charge_id') || $request->exists('status'),
            'pendingCount' => $pendingCount,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(Request $request): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $properties = EstateProperty::query()
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->get();

        $residents = Resident::query()
            ->with('unit.property')
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->get();
        $charges = ServiceCharge::query()
            ->with('property')
            ->where('business_id', $business->id)
            ->whereNotNull('property_id')
            ->orderBy('name')
            ->get();

        // Load unbilled utility readings grouped by unit_id for the create form preview
        $pendingUtilities = UtilityReading::where('business_id', $business->id)
            ->where('billed', false)
            ->orderBy('reading_date')
            ->get()
            ->groupBy('unit_id')
            ->map(fn ($group) => $group->map(fn ($r) => [
                'utility_type'   => $r->utility_type,
                'reading_date'   => $r->reading_date,
                'units_consumed' => $r->units_consumed,
                'rate_per_unit'  => $r->rate_per_unit,
                'amount'         => $r->amount,
            ])->values());

        return view('invoices.create', [
            'residents' => $residents,
            'charges' => $charges,
            'pendingUtilities' => $pendingUtilities,
            'chargeOptions' => $charges
                ->map(fn ($charge) => [
                    'id' => $charge->id,
                    'property_id' => $charge->property_id,
                    'name' => $charge->name,
                    'amount' => (float) $charge->amount,
                    'charge_behavior' => $charge->charge_behavior ?? 'fixed',
                ])
                ->values(),
            'properties' => $properties,
            'selectedPropertyId' => $request->query('property_id'),
            'selectedResidentId' => $request->query('resident_id'),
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

        $resident = Resident::query()
            ->with('unit.property')
            ->where('business_id', $businessId)
            ->findOrFail($data['resident_id']);
        $propertyId = $resident->unit?->property_id;

        $chargeIds = collect($data['items'])
            ->pluck('service_charge_id')
            ->filter(fn ($id) => $id !== null && $id !== '')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($chargeIds->isNotEmpty()) {
            if (! $propertyId) {
                return back()
                    ->withErrors(['items' => 'Assign this resident to a property unit before adding service charges.'])
                    ->withInput();
            }

            $invalidChargeExists = ServiceCharge::query()
                ->whereIn('id', $chargeIds)
                ->where(function ($query) use ($businessId, $propertyId) {
                    $query->where('business_id', '!=', $businessId);

                    $query->orWhereNull('property_id')
                        ->orWhere('property_id', '!=', $propertyId);
                })
                ->exists();

            if ($invalidChargeExists) {
                return back()
                    ->withErrors(['items' => 'One or more service charges do not apply to this resident property.'])
                    ->withInput();
            }
        }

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

        $business      = $resident->business ?? \App\Models\Business::find($businessId);
        $taxRate       = ($business?->tax_enabled && $business?->tax_rate > 0) ? (float) $business->tax_rate : 0.0;
        $taxAmount     = round($totals * $taxRate / 100, 2);
        $grandTotal    = $totals + $taxAmount;

        $invoice = Invoice::create([
            'business_id'       => $businessId,
            'resident_id'       => $data['resident_id'],
            'service_charge_id' => $singleServiceChargeId,
            'number'            => $data['number'],
            'issue_date'        => $issueDate,
            'due_date'          => $data['due_date'] ?? null,
            'tax_rate'          => $taxRate,
            'tax_amount'        => $taxAmount,
            'total'             => $grandTotal,
            'balance'           => $grandTotal,
            'status'            => $grandTotal > 0 ? 'pending' : 'closed',
            'notes'             => $data['notes'] ?? null,
        ]);

        $invoice->items()->createMany($lineItems->map(fn ($item) => ['business_id' => $businessId] + $item)->all());

        // Attach any unbilled utility readings for this resident's unit
        $unitId = $resident->unit?->id
            ?? $resident->leases()->whereIn('status', ['active', 'renewed'])->latest('start_date')->value('unit_id');

        if ($unitId) {
            $utilityReadings = UtilityReading::where('unit_id', $unitId)
                ->where('billed', false)
                ->orderBy('reading_date')
                ->get();

            foreach ($utilityReadings as $reading) {
                $invoice->items()->create([
                    'business_id'      => $businessId,
                    'service_charge_id' => null,
                    'description'      => ucfirst($reading->utility_type) . ' - ' . \Carbon\Carbon::parse($reading->reading_date)->format('d M Y')
                                       . ' (' . number_format($reading->units_consumed, 2) . ' units @ KES ' . number_format($reading->rate_per_unit, 2) . ')',
                    'quantity'         => 1,
                    'unit_price'       => $reading->amount,
                    'line_total'       => $reading->amount,
                ]);

                $reading->update(['billed' => true, 'invoice_id' => $invoice->id]);
            }
        }

        $invoice->syncTotals();

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('status', 'Invoice created.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['resident', 'items.serviceCharge', 'payments', 'adjustments']);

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
        $invoice->load(['resident', 'items.serviceCharge', 'adjustments', 'business', 'payments']);

        return view('invoices.print', [
            'invoice' => $invoice,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function sendBulkMessage(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $errorBag = trim((string) $request->input('error_bag', 'bulkInvoiceMessage'));

        $data = $request->validateWithBag($errorBag, [
            'channel' => ['required', 'in:sms,whatsapp,email'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:500'],
            'template_name' => ['nullable', 'string', 'max:100'],
            'template_language' => ['nullable', 'string', 'max:20'],
            'template_params' => ['nullable', 'string', 'max:500'],
            'service_charge_id' => [
                'nullable',
                Rule::exists('service_charges', 'id')->where(fn ($query) => $query->where('business_id', $business->id)),
            ],
            'resident_id' => [
                'nullable',
                Rule::exists('residents', 'id')->where(fn ($query) => $query->where('business_id', $business->id)),
            ],
        ]);

        $channel = $data['channel'];
        $message = trim((string) ($data['message'] ?? ''));
        $subject = trim((string) ($data['subject'] ?? ''));
        $templateName = trim((string) ($data['template_name'] ?? ''));
        $templateParamsRaw = trim((string) ($data['template_params'] ?? ''));

        $defaultTemplate = trim((string) ($business->whatsapp_default_template ?? ''));
        $defaultLanguage = trim((string) ($business->whatsapp_default_language ?? ''));

        if ($channel === 'whatsapp' && $templateName === '' && $defaultTemplate !== '') {
            $templateName = $defaultTemplate;
        }

        if ($channel === 'sms' && $message === '') {
            return back()->withErrors(['message' => 'Message is required for SMS.'], $errorBag)->withInput();
        }

        if ($channel === 'email' && $message === '') {
            return back()->withErrors(['message' => 'Message is required for email.'], $errorBag)->withInput();
        }

        if ($channel === 'whatsapp' && $templateName === '' && $message === '') {
            return back()->withErrors(['message' => 'Message or WhatsApp template name is required.'], $errorBag)->withInput();
        }

        if ($message === '' && $templateName !== '') {
            $message = 'template:' . $templateName;
        }

        $invoiceQuery = Invoice::query()
            ->with('resident')
            ->where('business_id', $business->id)
            ->when($data['resident_id'] ?? null, fn ($query, $id) => $query->where('resident_id', $id))
            ->when($data['service_charge_id'] ?? null, function ($query, $serviceChargeId) {
                $query->where(function ($query) use ($serviceChargeId) {
                    $query->where('service_charge_id', $serviceChargeId)
                        ->orWhereHas('items', fn ($items) => $items->where('service_charge_id', $serviceChargeId));
                });
            })
            ->where('balance', '>', 0)
            ->orderByDesc('issue_date')
            ->orderByDesc('created_at');

        $invoices = $invoiceQuery->get();
        if ($invoices->isEmpty()) {
            return back()->withErrors(['message' => 'No pending invoices found for those filters.'], $errorBag)->withInput();
        }

        $paramData = $this->parseTemplateParams($templateParamsRaw);

        $sent = 0;
        $failed = 0;
        $skipped = 0;

        $service = new CommunicationService();

        foreach ($invoices as $invoice) {
            $resident = $invoice->resident;
            $recipient = $channel === 'email'
                ? trim((string) ($resident?->email ?? ''))
                : trim((string) ($resident?->mobile_number ?? ''));
            if ($recipient === '') {
                $skipped++;
                continue;
            }
            $accountReference = $business->paymentAccountReference($resident);

            $tokenMap = [
                'name' => $resident?->name ?? 'Resident',
                'invoice_number' => $invoice->number,
                'invoice' => $invoice->number,
                'estate' => $business->name ?? config('app.name', 'RentalMaster'),
                'due_date' => optional($invoice->due_date)->format('d M Y') ?? '-',
                'issue_date' => optional($invoice->issue_date)->format('d M Y') ?? '-',
                'total' => number_format((float) $invoice->total, 2),
                'balance' => number_format((float) $invoice->balance, 2),
                'plot' => $resident?->plot_number ?? 'N/A',
                'paybill' => $business->mpesa_paybill_number ?? '',
                'account' => $accountReference ?? '',
            ];

            $resolvedMessage = $message !== '' ? $this->replaceTemplateTokens($message, $tokenMap) : $message;
            $resolvedSubject = $subject !== '' ? $this->replaceTemplateTokens($subject, $tokenMap) : $subject;

            $meta = [
                'invoice_id' => $invoice->id,
                'resident_id' => $invoice->resident_id,
                'message_type' => 'bulk_invoice',
            ];
            if ($resolvedSubject !== '') {
                $meta['subject'] = $resolvedSubject;
            }

            if ($templateName !== '') {
                $resolvedParams = $this->resolveTemplateParams($paramData, $tokenMap);
                $meta = array_merge($meta, $resolvedParams['named']);
                if (! empty($resolvedParams['ordered'])) {
                    $meta['template_params'] = $resolvedParams['ordered'];
                }
                $meta['template_name'] = $templateName;
                $meta['template_key'] = $templateName;

                if ($resolvedMessage !== '') {
                    $meta['message'] = $resolvedMessage;
                }

                $templateLanguage = trim((string) ($data['template_language'] ?? ''));
                if ($templateLanguage === '' && $defaultLanguage !== '') {
                    $templateLanguage = $defaultLanguage;
                }
                if ($templateLanguage !== '') {
                    $meta['template_language'] = $templateLanguage;
                }
            }

            $sendMessage = $resolvedMessage;
            if ($sendMessage === '' && $templateName !== '') {
                $sendMessage = 'template:' . $templateName;
            }

            $type = $channel === 'whatsapp' && $templateName !== '' ? 'template' : 'bulk';

            $log = $service->send(
                $business,
                $channel,
                $recipient,
                $sendMessage,
                $type,
                array_filter($meta, fn ($value) => $value !== null && $value !== '')
            );

            if ($log->status === 'sent') {
                $sent++;
            } else {
                $failed++;
            }
        }

        return back()->with('status', "Bulk message complete: {$sent} sent, {$failed} failed, {$skipped} skipped.");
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

    private function parseTemplateParams(string $raw): array
    {
        $raw = trim($raw);
        if ($raw === '') {
            return ['named' => [], 'ordered' => []];
        }

        $parts = array_values(array_filter(array_map('trim', explode(',', $raw)), fn ($v) => $v !== ''));
        $named = [];
        $ordered = [];

        foreach ($parts as $part) {
            if (str_contains($part, '=')) {
                [$key, $value] = array_map('trim', explode('=', $part, 2));
                if ($key !== '' && $value !== '') {
                    $named[$key] = $value;
                }
                continue;
            }

            if (str_contains($part, ':')) {
                [$key, $value] = array_map('trim', explode(':', $part, 2));
                if ($key !== '' && $value !== '') {
                    $named[$key] = $value;
                }
                continue;
            }

            $ordered[] = $part;
        }

        return ['named' => $named, 'ordered' => $ordered];
    }

    private function resolveTemplateParams(array $paramData, array $tokens): array
    {
        $named = [];
        foreach ($paramData['named'] ?? [] as $key => $value) {
            $named[$key] = $this->replaceTemplateTokens((string) $value, $tokens);
        }

        $ordered = [];
        foreach ($paramData['ordered'] ?? [] as $value) {
            $ordered[] = $this->replaceTemplateTokens((string) $value, $tokens);
        }

        return ['named' => $named, 'ordered' => $ordered];
    }

    private function replaceTemplateTokens(string $text, array $tokens): string
    {
        foreach ($tokens as $key => $value) {
            $text = str_replace('{{' . $key . '}}', (string) $value, $text);
            $text = str_replace('{{ ' . $key . ' }}', (string) $value, $text);
        }

        return $text;
    }
}
