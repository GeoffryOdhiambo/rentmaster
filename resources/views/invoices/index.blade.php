@extends('layouts.app')

@section('title', 'Invoices - EstateAdmin')
@section('page-breadcrumb', 'Invoices / Overview')
@section('page-title', 'Invoices')
@section('page-subtitle', 'Invoices are either pending (unpaid) or closed (settled).')

@section('content')
    @php
        $workspace = $currentBusiness ?? auth()->user()?->business;
        $bulkDefaultChannel = $workspace?->message_channel ?: 'sms';
        if ($bulkDefaultChannel === 'both') {
            $bulkDefaultChannel = 'sms';
        }
        $bulkMessageDefault = 'Hello {{name}}, invoice {{invoice_number}} for {{estate}} is due on {{due_date}}. Balance KES {{balance}}.';
    @endphp
    <section class="card">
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
                <form method="GET" action="{{ route('invoices.index') }}" style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:flex-end;">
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
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Number</th>
                            <th>Resident</th>
                            <th>Issue date</th>
                            <th>Due date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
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
                                 <td data-label="Due date">{{ optional($invoice->due_date)->format('d M Y') ?? '-' }}</td>
                                 <td data-label="Status">{{ ucfirst($invoice->status) }}</td>
                                 <td data-label="Total">KES {{ number_format($invoice->total, 2) }}</td>
                                <td data-label="Balance">KES {{ number_format($invoice->balance, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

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
            const isWhatsapp = bulkChannelEl && bulkChannelEl.value === 'whatsapp';
            bulkTemplateFields.forEach((field) => {
                field.style.display = isWhatsapp ? '' : 'none';
                const inputs = field.querySelectorAll('input, select, textarea');
                inputs.forEach((input) => {
                    input.disabled = !isWhatsapp;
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
