@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->number)
@section('page-breadcrumb', 'Invoices / Detail')
@section('page-title', 'Invoice ' . $invoice->number)
@section('page-subtitle', 'Issued ' . (optional($invoice->issue_date)->format('d M Y') ?? '-') . ' - Due ' . (optional($invoice->due_date)->format('d M Y') ?? '-'))

@section('content')
    @php
        $workspace = $currentBusiness ?? auth()->user()?->business;
        $defaultChannel = $workspace?->message_channel ?: 'sms';
        if (! in_array($defaultChannel, ['sms', 'whatsapp', 'email'], true)) {
            $defaultChannel = 'sms';
        }
        $estateName = $workspace?->name ?? 'your estate';
        $dueDateLabel = optional($invoice->due_date)->format('d M Y') ?? '-';
        $messageDefault = 'Hello ' . $invoice->resident->name
            . ', invoice ' . $invoice->number . ' for ' . $estateName
            . ' is due on ' . $dueDateLabel
            . '. Total KES ' . number_format($invoice->total, 2)
            . '. Balance KES ' . number_format($invoice->balance, 2) . '.';
        $emailSubjectDefault = 'Invoice ' . $invoice->number . ' from ' . ($workspace?->name ?? config('app.name', 'RentalMaster'));
        $paybill = trim((string) ($workspace?->mpesa_paybill_number ?? ''));
        $accountReference = $workspace?->paymentAccountReference($invoice->resident);
        $paymentParts = [];
        if ($paybill !== '') {
            $paymentParts[] = 'Paybill ' . $paybill;
        }
        if ($accountReference) {
            $paymentParts[] = 'Acc ' . $accountReference;
        }
        if (! empty($paymentParts)) {
            $messageDefault .= ' ' . implode(', ', $paymentParts) . '.';
        }
    @endphp
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Summary</h2>
                <p class="muted">Bill to {{ $invoice->resident->name }} - Plot {{ $invoice->resident->plot_number ?? 'N/A' }}</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                <span class="tag" style="background:#e0f2fe;color:#0369a1;">{{ ucfirst($invoice->status) }}</span>
                @if ((float) $invoice->balance > 0)
                    <button class="btn btn-primary" type="button" id="openPayNow">Pay now</button>
                    <button class="btn btn-secondary" type="button" id="openStkModal">Send STK</button>
                @endif
                <button class="btn btn-secondary" type="button" id="openInvoiceMessage">Send message</button>
                <a class="btn btn-secondary" href="{{ route('invoices.print', $invoice) }}">Print</a>
                <a class="btn btn-secondary" href="{{ route('invoices.index') }}">Back to invoices</a>
            </div>
        </div>
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif
        @error('stk')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror
        <div style="display:grid;gap:0.8rem;margin-top:1rem;">
            <div><strong>Resident:</strong> {{ $invoice->resident->name }}</div>
            <div class="muted">{{ $invoice->resident->mobile_number ?? 'No mobile listed' }}</div>
            @if ($invoice->notes)
                <div><strong>Notes:</strong> {{ $invoice->notes }}</div>
            @endif
        </div>
    </section>

    @php
        $itemsTotal = $invoice->items->sum('line_total');
        $adjustmentsTotal = $invoice->adjustments->sum('amount');
        $canManagePayments = \App\Support\RoleCapabilities::allows(auth()->user()?->role, 'payments', ['manage']);
    @endphp

    <section class="card">
        <div class="card-header">
            <h2 style="margin:0;">Line items</h2>
            <span class="tag" style="background:#f1f5f9;color:#475569;">{{ $invoice->items->count() }} items</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Unit price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr>
                            <td data-label="Description">
                                {{ $item->description }}
                                @if ($item->serviceCharge)
                                    <div class="muted">{{ $item->serviceCharge->name }}</div>
                                @endif
                            </td>
                            <td data-label="Quantity">{{ number_format($item->quantity, 2) }}</td>
                            <td data-label="Unit price">KES {{ number_format($item->unit_price, 2) }}</td>
                            <td data-label="Total">KES {{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="totals" style="text-align:right;margin-top:1rem;">
            <div><strong>Items total:</strong> KES {{ number_format($itemsTotal, 2) }}</div>
            @if ((float) $adjustmentsTotal !== 0.0)
                <div><strong>Adjustments:</strong> KES {{ number_format($adjustmentsTotal, 2) }}</div>
            @endif
            <div><strong>Total:</strong> KES {{ number_format($invoice->total, 2) }}</div>
            <div class="muted">Balance: KES {{ number_format($invoice->balance, 2) }}</div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Adjustments</h2>
                <p class="muted">Penalties, interest, waivers, discounts, credits, or refunds applied to this invoice.</p>
            </div>
        </div>
        @if ($invoice->adjustments->isEmpty())
            <p class="muted">No adjustments have been applied yet.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Amount</th>
                            @if ($canManagePayments)
                                <th></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->adjustments as $adjustment)
                            <tr>
                                <td data-label="Date">{{ optional($adjustment->applied_on)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Type">{{ \App\Models\InvoiceAdjustment::TYPES[$adjustment->type]['label'] ?? ucfirst($adjustment->type) }}</td>
                                <td data-label="Description">{{ $adjustment->description ?? '—' }}</td>
                                <td data-label="Amount">KES {{ number_format((float) $adjustment->amount, 2) }}</td>
                                @if ($canManagePayments)
                                    <td data-label="Actions" style="text-align:right;">
                                        @if ($adjustment->source === 'manual')
                                            <div class="row-actions">
                                                <form method="POST" action="{{ route('invoices.adjustments.destroy', [$invoice, $adjustment]) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="icon-button" type="submit" title="Remove adjustment" aria-label="Remove adjustment">
                                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v5"></path><path d="M14 11v5"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="muted">Auto</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($canManagePayments)
            <div class="adjustment-panel" style="margin-top:1rem;">
                @if ($errors->has('adjustment'))
                    <div class="alert" style="margin-bottom:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                        {{ $errors->first('adjustment') }}
                    </div>
                @endif
                <button
                    class="btn btn-secondary adjustment-toggle"
                    type="button"
                    id="toggleAdjustmentForm"
                    aria-expanded="false"
                    aria-controls="adjustmentFormWrap"
                >
                    <span>Add adjustment</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                </button>
                <div class="adjustment-form-wrap" id="adjustmentFormWrap" hidden>
                    <form method="POST" action="{{ route('invoices.adjustments.store', $invoice) }}" class="adjustment-form">
                        @csrf
                        <input type="hidden" name="redirect_to" value="{{ route('invoices.show', $invoice) }}">
                        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                            <label>
                                <span>Type</span>
                                <select name="type" required>
                                    @foreach (\App\Models\InvoiceAdjustment::TYPES as $value => $meta)
                                        <option value="{{ $value }}" @selected(old('type') === $value)>{{ $meta['label'] }}</option>
                                    @endforeach
                                </select>
                                @error('type') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                            </label>
                            <label>
                                <span>Amount (KES)</span>
                                <input type="number" min="0.01" step="0.01" name="amount" value="{{ old('amount') }}" required>
                                @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                            </label>
                            <label>
                                <span>Applied on</span>
                                <input type="date" name="applied_on" value="{{ old('applied_on', now()->toDateString()) }}">
                                @error('applied_on') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                            </label>
                        </div>
                        <label>
                            <span>Description (optional)</span>
                            <input type="text" name="description" value="{{ old('description') }}" placeholder="Optional note">
                            @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                        </label>
                        <div style="text-align:right;">
                            <button class="btn btn-primary" type="submit">Save adjustment</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </section>

    <section class="card">
        <h2 style="margin-top:0;">Payments applied</h2>
        @if ($invoice->payments->isEmpty())
            <p class="muted">No payments have been applied yet.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->payments as $payment)
                            <tr>
                                <td data-label="Date">{{ optional($payment->paid_on)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Reference">{{ $payment->reference ?? $payment->method ?? '-' }}</td>
                                <td data-label="Amount">KES {{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('modals')
    <div class="modal" id="payNowModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="payNowTitle">
            <button class="modal-close" type="button" data-close-pay aria-label="Close pay now modal">&times;</button>
            <h2 class="modal-title" id="payNowTitle">Record payment</h2>
            <p class="muted" style="margin-bottom:1rem;">
                Invoice <strong>{{ $invoice->number }}</strong> &middot; Balance KES {{ number_format($invoice->balance, 2) }}
            </p>

            @php
                $defaultChargeId = $invoice->service_charge_id
                    ?? ($invoice->items->firstWhere('service_charge_id')?->service_charge_id);
            @endphp

            <form method="POST" action="{{ route('payments.store') }}" style="display:grid;gap:0.8rem;">
                @csrf
                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                <input type="hidden" name="resident_id" value="{{ $invoice->resident_id }}">
                <input type="hidden" name="redirect_to" value="{{ route('invoices.show', $invoice) }}">

                <label>
                    <span>Payment type</span>
                    <select name="type">
                        <option value="rent"    @selected(old('type','rent')==='rent')>Rent</option>
                        <option value="deposit" @selected(old('type')==='deposit')>Deposit</option>
                        <option value="refund"  @selected(old('type')==='refund')>Refund</option>
                        <option value="other"   @selected(old('type')==='other')>Other</option>
                    </select>
                </label>
                <label>
                    <span>Service charge (optional)</span>
                    <select name="service_charge_id">
                        <option value="">No charge selected</option>
                        @foreach (($charges ?? collect()) as $charge)
                            <option value="{{ $charge->id }}" {{ (string) old('service_charge_id', $defaultChargeId) === (string) $charge->id ? 'selected' : '' }}>
                                {{ $charge->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('service_charge_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span>Amount (KES)</span>
                    <input type="number" min="0" step="0.01" name="amount" value="{{ old('amount', $invoice->balance) }}" required>
                    @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Paid on</span>
                        <input type="date" name="paid_on" value="{{ old('paid_on', now()->toDateString()) }}">
                        @error('paid_on') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Method</span>
                        <input type="text" name="method" value="{{ old('method', 'MPesa') }}" placeholder="MPesa / Cash / Bank">
                        @error('method') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label>
                    <span>Reference (optional)</span>
                    <input type="text" name="reference" value="{{ old('reference') }}" placeholder="MPesa code / receipt no">
                    @error('reference') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span>Notes (optional)</span>
                    <textarea name="notes" placeholder="Optional note">{{ old('notes') }}</textarea>
                    @error('notes') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-pay>Cancel</button>
                    <button class="btn btn-primary" type="submit">Save payment</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal" id="stkModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="stkTitle">
            <button class="modal-close" type="button" data-close-stk aria-label="Close STK modal">&times;</button>
            <h2 class="modal-title" id="stkTitle">Send M-Pesa STK</h2>
            <p class="muted" style="margin-bottom:1rem;">
                Invoice <strong>{{ $invoice->number }}</strong> &middot; Amount KES {{ number_format($invoice->balance, 2) }}
            </p>
            <form method="POST" action="{{ route('invoices.stk', $invoice) }}" style="display:grid;gap:0.8rem;">
                @csrf
                <label>
                    <span>Phone number</span>
                    <input type="text" name="phone" value="{{ old('phone', $invoice->resident->mobile_number) }}" placeholder="2547XXXXXXXX" required>
                    @error('phone') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-stk>Cancel</button>
                    <button class="btn btn-primary" type="submit">Send STK</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal" id="invoiceMessageModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="invoiceMessageTitle">
            <button class="modal-close" type="button" data-close-invoice-message aria-label="Close invoice message modal">&times;</button>
            <h2 class="modal-title" id="invoiceMessageTitle">Send invoice message</h2>
            <p class="muted" style="margin-bottom:1rem;">
                Invoice <strong>{{ $invoice->number }}</strong> &middot; Balance KES {{ number_format($invoice->balance, 2) }}
            </p>

            @if ($errors->hasBag('invoiceMessage'))
                <div class="alert" style="margin-bottom:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                    @foreach ($errors->getBag('invoiceMessage')->all() as $message)
                        <div>{{ $message }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('communications.send') }}" style="display:grid;gap:0.8rem;">
                @csrf
                <input type="hidden" name="type" value="invoice">
                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                <input type="hidden" name="error_bag" value="invoiceMessage">
                <input type="hidden" name="redirect_to" value="{{ route('invoices.show', $invoice) }}">

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Channel</span>
                        <select name="channel" id="invoiceMessageChannel">
                            <option value="sms" @selected(old('channel', $defaultChannel) === 'sms')>SMS</option>
                            <option value="whatsapp" @selected(old('channel', $defaultChannel) === 'whatsapp')>WhatsApp</option>
                            <option value="email" @selected(old('channel', $defaultChannel) === 'email')>Email</option>
                        </select>
                    </label>
                    <label>
                        <span id="invoiceRecipientLabel">Recipient (phone)</span>
                        <input
                            id="invoiceRecipient"
                            type="text"
                            name="recipient"
                            value="{{ old('recipient', $invoice->resident->mobile_number) }}"
                            data-phone="{{ $invoice->resident->mobile_number }}"
                            data-email="{{ $invoice->resident->email }}"
                            placeholder="2547XXXXXXXX"
                            required
                        >
                    </label>
                    <label class="js-invoice-email">
                        <span>Email subject</span>
                        <input id="invoiceSubject" type="text" name="subject" value="{{ old('subject', $emailSubjectDefault) }}" placeholder="Subject line">
                    </label>
                </div>

                <div class="grid js-invoice-whatsapp" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>WhatsApp template key (optional)</span>
                        <input
                            id="invoiceTemplateName"
                            type="text"
                            name="template_name"
                            value="{{ old('template_name', $workspace->whatsapp_default_template ?? '') }}"
                            placeholder="e.g. service_charge_due"
                        >
                    </label>
                    <label>
                        <span>Template language</span>
                        <input type="text" name="template_language" value="{{ old('template_language', $workspace->whatsapp_default_language ?? 'en_US') }}" placeholder="en_US">
                    </label>
                </div>

                <label class="js-invoice-whatsapp">
                    <span>Template parameters (optional)</span>
                    <input
                        type="text"
                        name="template_params"
                        value="{{ old('template_params') }}"
                        placeholder="name=John, amount=5000 or John, 5000"
                    >
                </label>

                <label>
                    <span>Message</span>
                    <textarea id="invoiceMessageBody" name="message" rows="3" placeholder="Type the message">{{ old('message', $messageDefault) }}</textarea>
                </label>

                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-invoice-message>Cancel</button>
                    <button class="btn btn-primary" type="submit">Send message</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('styles')
    <style>
        .adjustment-panel {
            display: grid;
            gap: 0.85rem;
        }

        .adjustment-toggle {
            justify-self: end;
        }

        .adjustment-toggle svg {
            transition: transform 0.18s ease;
        }

        .adjustment-toggle[aria-expanded="true"] svg {
            transform: rotate(180deg);
        }

        .adjustment-form-wrap {
            padding: 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #f8fafc;
        }

        .adjustment-form {
            display: grid;
            gap: 0.8rem;
        }

        @media (max-width: 700px) {
            .adjustment-toggle {
                justify-self: stretch;
                width: 100%;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        const payModal = document.getElementById('payNowModal');
        const openPayBtn = document.getElementById('openPayNow');
        const closePayButtons = payModal?.querySelectorAll('[data-close-pay]') ?? [];

        const stkModal = document.getElementById('stkModal');
        const openStkBtn = document.getElementById('openStkModal');
        const closeStkButtons = stkModal?.querySelectorAll('[data-close-stk]') ?? [];

        const invoiceMessageModal = document.getElementById('invoiceMessageModal');
        const openInvoiceMessageBtn = document.getElementById('openInvoiceMessage');
        const closeInvoiceMessageButtons = invoiceMessageModal?.querySelectorAll('[data-close-invoice-message]') ?? [];
        const invoiceChannelEl = document.getElementById('invoiceMessageChannel');
        const invoiceTemplateEl = document.getElementById('invoiceTemplateName');
        const invoiceMessageEl = document.getElementById('invoiceMessageBody');
        const invoiceTemplateFields = invoiceMessageModal?.querySelectorAll('.js-invoice-whatsapp') ?? [];
        const invoiceEmailFields = invoiceMessageModal?.querySelectorAll('.js-invoice-email') ?? [];
        const invoiceRecipientLabel = document.getElementById('invoiceRecipientLabel');
        const invoiceRecipientInput = document.getElementById('invoiceRecipient');
        const adjustmentToggle = document.getElementById('toggleAdjustmentForm');
        const adjustmentFormWrap = document.getElementById('adjustmentFormWrap');

        const open = (target) => {
            target?.classList.add('open');
            target?.setAttribute('aria-hidden', 'false');
        };

        const close = (target) => {
            target?.classList.remove('open');
            target?.setAttribute('aria-hidden', 'true');
        };

        openPayBtn?.addEventListener('click', () => open(payModal));
        closePayButtons.forEach((btn) => btn.addEventListener('click', () => close(payModal)));
        openStkBtn?.addEventListener('click', () => open(stkModal));
        closeStkButtons.forEach((btn) => btn.addEventListener('click', () => close(stkModal)));
        openInvoiceMessageBtn?.addEventListener('click', () => open(invoiceMessageModal));
        closeInvoiceMessageButtons.forEach((btn) => btn.addEventListener('click', () => close(invoiceMessageModal)));

        payModal?.addEventListener('click', (event) => {
            if (event.target === payModal) {
                close(payModal);
            }
        });

        stkModal?.addEventListener('click', (event) => {
            if (event.target === stkModal) {
                close(stkModal);
            }
        });

        invoiceMessageModal?.addEventListener('click', (event) => {
            if (event.target === invoiceMessageModal) {
                close(invoiceMessageModal);
            }
        });

        const syncInvoiceTemplate = () => {
            const channel = invoiceChannelEl?.value ?? 'sms';
            const isWhatsapp = channel === 'whatsapp';
            const isEmail = channel === 'email';
            invoiceTemplateFields.forEach((field) => {
                field.style.display = isWhatsapp ? '' : 'none';
                const inputs = field.querySelectorAll('input, select, textarea');
                inputs.forEach((input) => {
                    input.disabled = !isWhatsapp;
                });
            });

            invoiceEmailFields.forEach((field) => {
                field.style.display = isEmail ? '' : 'none';
                const inputs = field.querySelectorAll('input, select, textarea');
                inputs.forEach((input) => {
                    input.disabled = !isEmail;
                });
            });

            if (invoiceRecipientLabel) {
                invoiceRecipientLabel.textContent = isEmail ? 'Recipient (email)' : 'Recipient (phone)';
            }
            if (invoiceRecipientInput) {
                const phoneValue = invoiceRecipientInput.dataset.phone ?? '';
                const emailValue = invoiceRecipientInput.dataset.email ?? '';
                if (isEmail) {
                    if (invoiceRecipientInput.value.trim() === '' || invoiceRecipientInput.value === phoneValue) {
                        invoiceRecipientInput.value = emailValue;
                    }
                    invoiceRecipientInput.placeholder = 'name@example.com';
                    invoiceRecipientInput.type = 'email';
                } else {
                    if (invoiceRecipientInput.value.trim() === '' || invoiceRecipientInput.value === emailValue) {
                        invoiceRecipientInput.value = phoneValue;
                    }
                    invoiceRecipientInput.placeholder = '2547XXXXXXXX';
                    invoiceRecipientInput.type = 'text';
                }
            }

            const wantsTemplate = isWhatsapp && invoiceTemplateEl && invoiceTemplateEl.value.trim() !== '';
            if (invoiceMessageEl) {
                invoiceMessageEl.required = !isWhatsapp || !wantsTemplate;
            }
        };

        invoiceChannelEl?.addEventListener('change', syncInvoiceTemplate);
        invoiceTemplateEl?.addEventListener('input', syncInvoiceTemplate);
        syncInvoiceTemplate();

        const setAdjustmentFormOpen = (isOpen) => {
            if (!adjustmentToggle || !adjustmentFormWrap) return;
            adjustmentToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            adjustmentFormWrap.hidden = !isOpen;
        };

        adjustmentToggle?.addEventListener('click', () => {
            setAdjustmentFormOpen(adjustmentToggle.getAttribute('aria-expanded') !== 'true');
        });

        @if ($errors->any()
            && ! $errors->has('stk')
            && ! $errors->has('adjustment')
            && ! $errors->has('type')
            && ! $errors->has('applied_on')
            && ! $errors->has('description'))
            open(payModal);
        @endif

        @if ($errors->has('adjustment') || $errors->has('type') || $errors->has('amount') || $errors->has('applied_on') || $errors->has('description'))
            setAdjustmentFormOpen(true);
        @endif

        @if ($errors->has('stk') || $errors->has('phone'))
            open(stkModal);
        @endif

        @if ($errors->hasBag('invoiceMessage'))
            open(invoiceMessageModal);
        @endif
    </script>
@endpush
