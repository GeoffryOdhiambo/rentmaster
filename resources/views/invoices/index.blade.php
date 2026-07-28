@extends('layouts.app')

@section('title', 'Invoices - RentalMaster')
@section('page-breadcrumb', 'Invoices / Overview')
@section('page-title', 'Invoices')
@section('page-subtitle', 'Invoices are either pending (unpaid) or closed (settled).')

@section('content')
    @php
        $workspace = $currentBusiness ?? auth()->user()?->business;
        $bulkDefaultChannel = $workspace?->message_channel ?: 'sms';
        if (! in_array($bulkDefaultChannel, ['sms', 'whatsapp', 'email'], true)) {
            $bulkDefaultChannel = 'sms';
        }
        $bulkMessageDefault = 'Hello {{name}}, invoice {{invoice_number}} for {{estate}} is due on {{due_date}}. Balance KES {{balance}}.';
        $bulkSubjectDefault = 'Invoice reminder from ' . ($workspace?->name ?? config('app.name', 'RentalMaster'));
        $invoiceCount = $invoices->count();
        $pendingCountLocal = $invoices->filter(fn ($invoice) => (float) $invoice->balance > 0)->count();
        $closedCount = $invoiceCount - $pendingCountLocal;
        $totalBilled = (float) $invoices->sum('total');
        $totalBalance = (float) $invoices->sum('balance');
        $today = \Carbon\Carbon::today();
        $overdueCount = $invoices->filter(fn ($invoice) => (float) $invoice->balance > 0 && $invoice->due_date && $invoice->due_date->lt($today))->count();
    @endphp
    <section class="card" style="margin-bottom:1.5rem;">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Invoice pulse</h2>
                <p class="muted">Quick snapshot of what is billed and outstanding in this view.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <span class="tag" style="background:#eef2ff;color:#3730a3;">{{ $invoiceCount }} total</span>
                <span class="tag" style="background:#ecfdf5;color:#065f46;">{{ $closedCount }} closed</span>
                <span class="tag" style="background:#fef3c7;color:#92400e;">{{ $pendingCountLocal }} pending</span>
                <span class="tag" style="background:#fee2e2;color:#b91c1c;">{{ $overdueCount }} overdue</span>
            </div>
        </div>
        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;">
            <div class="panel" style="padding:1rem;border:1px solid #e2e8f0;background:#f8fafc;">
                <div class="muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.08em;">Total billed</div>
                <div style="font-size:1.4rem;font-weight:700;">KES {{ number_format($totalBilled, 2) }}</div>
            </div>
            <div class="panel" style="padding:1rem;border:1px solid #e2e8f0;background:#fff7ed;">
                <div class="muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.08em;">Outstanding balance</div>
                <div style="font-size:1.4rem;font-weight:700;color:#b45309;">KES {{ number_format($totalBalance, 2) }}</div>
            </div>
        </div>
    </section>
    <section class="card invoice-list-card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Pending & closed invoices</h2>
                <p class="muted">Stay on top of balances and due dates.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:flex-end;">
                @if (! empty($selectedResident))
                    <div class="tag" style="background:#eef2ff;color:#3730a3;">
                        Resident: {{ $selectedResident->name }}
                    </div>
                @endif
                <form method="GET" action="{{ route('invoices.index') }}" style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:flex-end;background:#f8fafc;padding:0.75rem;border-radius:6px;border:1px solid #e2e8f0;">
                    @if (! empty($selectedResident))
                        <input type="hidden" name="resident_id" value="{{ $selectedResident->id }}">
                    @endif
                    <label style="display:grid;gap:0.25rem;">
                        <span class="muted" style="font-size:0.85rem;">Service charge</span>
                        <select name="service_charge_id" onchange="this.form.submit()" style="min-width:14rem;">
                            <option value="">All service charges</option>
                            @foreach ($charges as $charge)
                                <option value="{{ $charge->id }}" @selected((string) $selectedChargeId === (string) $charge->id)>
                                    {{ $charge->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_charge_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label style="display:grid;gap:0.25rem;">
                        <span class="muted" style="font-size:0.85rem;">Status</span>
                        <select name="status" onchange="this.form.submit()" style="min-width:10rem;">
                            <option value="">All statuses</option>
                            @foreach ($statusOptions as $value => $label)
                                <option value="{{ $value }}" @selected((string) $selectedStatus === (string) $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    @if (! empty($showClear))
                        <a class="btn btn-secondary" href="{{ route('invoices.index') }}">Clear</a>
                    @endif
                </form>
                <a class="btn btn-secondary" href="{{ route('charges.index') }}">Service charges</a>
                <button class="btn btn-secondary" type="button" id="openBulkMessage" {{ ($pendingCount ?? 0) > 0 ? '' : 'disabled' }}>
                    Send bulk message
                </button>
                <a class="btn btn-primary" href="{{ route('invoices.create') }}">Create invoice</a>
            </div>
        </div>

        @if ($invoices->isEmpty())
            <p class="empty-state">
                @if (! empty($showClear))
                    No invoices found for those filters.
                @else
                    No invoices have been generated yet.
                @endif
            </p>
        @else
            <div class="invoice-table-wrap" aria-label="Invoice list">
                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th>Number</th>
                            <th>Resident</th>
                            <th>Issue date</th>
                            <th>Due date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Balance</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            @php
                                $isOverdue = (float) $invoice->balance > 0 && $invoice->due_date && $invoice->due_date->lt($today);
                            @endphp
                            <tr>
                                 <td data-label="Number"><a href="{{ route('invoices.show', $invoice) }}" style="text-decoration:none;color:#1d4ed8;">{{ $invoice->number }}</a></td>
                                 <td data-label="Resident">
                                     @if ($invoice->resident)
                                         <a href="{{ route('residents.show', $invoice->resident) }}" style="text-decoration:none;color:inherit;">
                                             {{ $invoice->resident->name }}
                                         </a>
                                     @else
                                         —
                                     @endif
                                 </td>
                                 <td data-label="Issue date">{{ optional($invoice->issue_date)->format('d M Y') ?? '-' }}</td>
                                 <td data-label="Due date">
                                     {{ optional($invoice->due_date)->format('d M Y') ?? '-' }}
                                     @if ($isOverdue)
                                         <span class="tag" style="margin-left:0.4rem;background:#fee2e2;color:#b91c1c;">Overdue</span>
                                     @endif
                                 </td>
                                 <td data-label="Status">
                                     <span class="tag" style="background:{{ (float) $invoice->balance > 0 ? '#fef3c7' : '#ecfdf5' }};color:{{ (float) $invoice->balance > 0 ? '#92400e' : '#065f46' }};">
                                         {{ (float) $invoice->balance > 0 ? 'Pending' : 'Closed' }}
                                     </span>
                                 </td>
                                 <td data-label="Total">KES {{ number_format($invoice->total, 2) }}</td>
                                 <td data-label="Balance" style="font-weight:600;color:{{ (float) $invoice->balance > 0 ? '#b91c1c' : '#047857' }};">
                                     KES {{ number_format($invoice->balance, 2) }}
                                 </td>
                                 <td data-label="Actions" style="text-align:right;">
                                     <a class="icon-button" href="{{ route('invoices.show', $invoice) }}" title="View invoice" aria-label="View invoice {{ $invoice->number }}">
                                         <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                     </a>
                                 </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('styles')
    <style>
        .invoice-list-card {
            min-width: 0;
            overflow: hidden;
        }

        .invoice-table-wrap {
            margin-top: 1.15rem;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
            overflow-y: hidden;
            background: #ffffff;
            -webkit-overflow-scrolling: touch;
        }

        .invoice-table-wrap::-webkit-scrollbar {
            height: 10px;
        }

        .invoice-table-wrap::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 999px;
        }

        .invoice-table-wrap::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        .invoice-table {
            width: max-content;
            min-width: 880px;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .invoice-table th {
            padding: 0.85rem 1rem;
            background: #f8fafc;
            color: #5b6f8d;
            font-size: 0.75rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .invoice-table td {
            padding: 0.95rem 1rem;
            vertical-align: middle;
            line-height: 1.35;
        }

        .invoice-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .invoice-table th:nth-child(1),
        .invoice-table td:nth-child(1) {
            min-width: 160px;
        }

        .invoice-table th:nth-child(2),
        .invoice-table td:nth-child(2) {
            min-width: 150px;
        }

        .invoice-table th:nth-child(3),
        .invoice-table td:nth-child(3),
        .invoice-table th:nth-child(4),
        .invoice-table td:nth-child(4) {
            min-width: 120px;
        }

        .invoice-table th:nth-child(6),
        .invoice-table td:nth-child(6),
        .invoice-table th:nth-child(7),
        .invoice-table td:nth-child(7) {
            min-width: 135px;
            white-space: nowrap;
        }

        .invoice-table th:nth-child(8),
        .invoice-table td:nth-child(8) {
            min-width: 80px;
            text-align: right;
            white-space: nowrap;
        }

        @media (max-width: 700px) {
            .invoice-table {
                min-width: 840px;
            }

            .invoice-table thead {
                display: table-header-group;
            }

            .invoice-table tbody tr {
                display: table-row;
                box-shadow: none;
                padding: 0;
            }

            .invoice-table tbody td {
                display: table-cell;
                padding: 0.9rem 1rem;
                border-bottom: 1px solid #e2e8f0;
            }

            .invoice-table tbody td::before {
                content: none;
            }
        }
    </style>
@endpush

@push('modals')
    <div class="modal" id="bulkMessageModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="bulkMessageTitle">
            <button class="modal-close" type="button" data-close-bulk-message aria-label="Close bulk message modal">&times;</button>
            <h2 class="modal-title" id="bulkMessageTitle">Send bulk invoice message</h2>
            <p class="muted" style="margin-bottom:1rem;">
                {{ $pendingCount ?? 0 }} pending invoice{{ ($pendingCount ?? 0) === 1 ? '' : 's' }} will be messaged.
            </p>

            @if ($errors->hasBag('bulkInvoiceMessage'))
                <div class="alert" style="margin-bottom:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                    @foreach ($errors->getBag('bulkInvoiceMessage')->all() as $message)
                        <div>{{ $message }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('invoices.bulk-message') }}" style="display:grid;gap:0.8rem;">
                @csrf
                <input type="hidden" name="error_bag" value="bulkInvoiceMessage">
                @if (! empty($selectedResident))
                    <input type="hidden" name="resident_id" value="{{ $selectedResident->id }}">
                @endif
                @if (! empty($selectedChargeId))
                    <input type="hidden" name="service_charge_id" value="{{ $selectedChargeId }}">
                @endif

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Channel</span>
                        <select name="channel" id="bulkMessageChannel">
                            <option value="sms" @selected(old('channel', $bulkDefaultChannel) === 'sms')>SMS</option>
                            <option value="whatsapp" @selected(old('channel', $bulkDefaultChannel) === 'whatsapp')>WhatsApp</option>
                            <option value="email" @selected(old('channel', $bulkDefaultChannel) === 'email')>Email</option>
                        </select>
                    </label>
                    <label class="js-bulk-whatsapp">
                        <span>WhatsApp template key (optional)</span>
                        <input
                            id="bulkTemplateName"
                            type="text"
                            name="template_name"
                            value="{{ old('template_name', $workspace->whatsapp_default_template ?? '') }}"
                            placeholder="e.g. service_charge_due"
                        >
                    </label>
                </div>

                <div class="grid js-bulk-whatsapp" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Template language</span>
                        <input type="text" name="template_language" value="{{ old('template_language', $workspace->whatsapp_default_language ?? 'en_US') }}" placeholder="en_US">
                    </label>
                    <label>
                        <span>Template parameters (optional)</span>
                        <input type="text" name="template_params" value="{{ old('template_params') }}" placeholder="name=@{{name}}, balance=@{{balance}}">
                    </label>
                </div>

                <label class="js-bulk-email">
                    <span>Email subject</span>
                    <input type="text" name="subject" value="{{ old('subject', $bulkSubjectDefault) }}" placeholder="Subject line">
                </label>

                <label>
                    <span>Message</span>
                    <textarea id="bulkMessageBody" name="message" rows="3" placeholder="Type the message">{{ old('message', $bulkMessageDefault) }}</textarea>
                    <small class="muted">Available tokens: {{ '{' }}{{ 'name' }}{{ '}' }}, {{ '{' }}{{ 'invoice_number' }}{{ '}' }}, {{ '{' }}{{ 'due_date' }}{{ '}' }}, {{ '{' }}{{ 'balance' }}{{ '}' }}, {{ '{' }}{{ 'estate' }}{{ '}' }}, {{ '{' }}{{ 'paybill' }}{{ '}' }}, {{ '{' }}{{ 'account' }}{{ '}' }}.</small>
                </label>

                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-bulk-message>Cancel</button>
                    <button class="btn btn-primary" type="submit">Send bulk message</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const bulkModal = document.getElementById('bulkMessageModal');
        const openBulkBtn = document.getElementById('openBulkMessage');
        const closeBulkButtons = bulkModal?.querySelectorAll('[data-close-bulk-message]') ?? [];
        const bulkChannelEl = document.getElementById('bulkMessageChannel');
        const bulkTemplateEl = document.getElementById('bulkTemplateName');
        const bulkMessageEl = document.getElementById('bulkMessageBody');
        const bulkTemplateFields = bulkModal?.querySelectorAll('.js-bulk-whatsapp') ?? [];
        const bulkEmailFields = bulkModal?.querySelectorAll('.js-bulk-email') ?? [];

        const openBulkModal = () => {
            bulkModal?.classList.add('open');
            bulkModal?.setAttribute('aria-hidden', 'false');
        };

        const closeBulkModal = () => {
            bulkModal?.classList.remove('open');
            bulkModal?.setAttribute('aria-hidden', 'true');
        };

        openBulkBtn?.addEventListener('click', openBulkModal);
        closeBulkButtons.forEach((btn) => btn.addEventListener('click', closeBulkModal));
        bulkModal?.addEventListener('click', (event) => {
            if (event.target === bulkModal) {
                closeBulkModal();
            }
        });

        const syncBulkTemplate = () => {
            const channel = bulkChannelEl?.value ?? 'sms';
            const isWhatsapp = channel === 'whatsapp';
            const isEmail = channel === 'email';
            bulkTemplateFields.forEach((field) => {
                field.style.display = isWhatsapp ? '' : 'none';
                const inputs = field.querySelectorAll('input, select, textarea');
                inputs.forEach((input) => {
                    input.disabled = !isWhatsapp;
                });
            });

            bulkEmailFields.forEach((field) => {
                field.style.display = isEmail ? '' : 'none';
                const inputs = field.querySelectorAll('input, select, textarea');
                inputs.forEach((input) => {
                    input.disabled = !isEmail;
                });
            });

            const wantsTemplate = isWhatsapp && bulkTemplateEl && bulkTemplateEl.value.trim() !== '';
            if (bulkMessageEl) {
                bulkMessageEl.required = !isWhatsapp || !wantsTemplate;
            }
        };

        bulkChannelEl?.addEventListener('change', syncBulkTemplate);
        bulkTemplateEl?.addEventListener('input', syncBulkTemplate);
        syncBulkTemplate();

        @if ($errors->hasBag('bulkInvoiceMessage'))
            openBulkModal();
        @endif
    </script>
@endpush
