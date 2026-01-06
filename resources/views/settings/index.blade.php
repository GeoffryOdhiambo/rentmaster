@extends('layouts.app')

@section('title', 'Workspace settings - EstateAdmin')
@section('page-breadcrumb', 'Workspace / Settings')
@section('page-title', 'Workspace settings')
@section('page-subtitle', 'Keep your workspace profile and ownership details up to date.')

@section('content')
    @php
        $workspace = $currentBusiness ?? auth()->user()?->business;
        $owner = auth()->user();
    @endphp

    @if (session('status'))
        <div class="alert">
            {{ session('status') }}
        </div>
    @endif
    @error('generate_invoices')
        <div class="alert" style="border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
            {{ $message }}
        </div>
    @enderror

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Help</p>
                <h2 style="margin: 0;">MRA Secretary guide (PDF)</h2>
                <p class="muted">Download the step-by-step user guide for the secretary and committee.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('guides.mra-secretary') }}">Download PDF</a>
        </div>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Workspace profile</p>
                <h2 style="margin: 0;">{{ $workspace->name ?? 'Workspace not set' }}</h2>
                <p class="muted">Review the public details that appear on invoices, notices, and invites.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to dashboard</a>
        </div>
        <div class="grid" style="margin-top: 1.5rem;">
            <div>
                <label>
                    Workspace name
                    <input type="text" value="{{ $workspace->name ?? 'Not provided' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Workspace slug
                    <input type="text" value="{{ $workspace->slug ?? 'Not generated yet' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Contact email
                    <input type="text" value="{{ $owner->email ?? 'N/A' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Billing phone
                    <input type="text" value="{{ $owner->phone ?? 'Add a phone when editing profile' }}" disabled>
                </label>
            </div>
        </div>
        <p class="muted" style="margin-top: 1rem;">
            Editing from the UI is coming soon. Reach out to support to update ownership or billing contacts.
        </p>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Ownership</p>
                <h3 style="margin: 0;">Account owner</h3>
                <p class="muted">These credentials have access to every estate inside this workspace.</p>
            </div>
            <span class="status-pill status-pill--success">Primary</span>
        </div>
        <div class="grid" style="margin-top: 1.2rem;">
            <div>
                <label>
                    Admin name
                    <input type="text" value="{{ $owner->name ?? 'Not set' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Admin email
                    <input type="text" value="{{ $owner->email ?? 'N/A' }}" disabled>
                </label>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Billing automation</p>
                <h3 style="margin:0;">Generate monthly invoices</h3>
                <p class="muted">Create invoices for every resident based on a service charge.</p>
            </div>
            <button class="btn btn-primary" type="button" id="openInvoiceModal" {{ $serviceCharges->isEmpty() ? 'disabled' : '' }}>
                Generate invoices
            </button>
        </div>
        @if ($serviceCharges->isEmpty())
            <p class="muted" style="margin-top:1rem;">Add a service charge first to enable batch invoicing.</p>
        @else
            <p class="muted" style="margin-top:1rem;">Each service charge tracks its own next due date. Use the modal to bill everyone and roll the schedule forward automatically.</p>
        @endif
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Payments</p>
                <h3 style="margin:0;">M-Pesa integration</h3>
                <p class="muted">Configure Safaricom Daraja credentials and default charge mapping for webhooks and STK.</p>
            </div>
        </div>

        @php
            $callbackUrl = route('mpesa.stk.callback');
            $c2bValidationUrl = route('mpesa.validation');
            $c2bConfirmationUrl = route('mpesa.confirmation');
        @endphp

        <div class="muted" style="margin-top: 1rem;">
            Webhook endpoints for this tenant:
            <div><strong>Validation:</strong> {{ $c2bValidationUrl }}</div>
            <div><strong>Confirmation:</strong> {{ $c2bConfirmationUrl }}</div>
            <div><strong>STK callback:</strong> {{ $callbackUrl }}</div>
        </div>

        <form method="POST" action="{{ route('settings.mpesa.update') }}" style="display:grid;gap:1rem;margin-top:1.5rem;">
            @csrf
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    M-Pesa Base URL
                    <input type="text" name="mpesa_base_url" value="{{ old('mpesa_base_url', $workspace->mpesa_base_url ?? '') }}" placeholder="https://sandbox.safaricom.co.ke">
                    @error('mpesa_base_url') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Paybill number (optional)
                    <input type="text" name="mpesa_paybill_number" value="{{ old('mpesa_paybill_number', $workspace->mpesa_paybill_number ?? '') }}" placeholder="e.g. 522522">
                    @error('mpesa_paybill_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Short code
                    <input type="text" name="mpesa_short_code" value="{{ old('mpesa_short_code', $workspace->mpesa_short_code ?? '') }}" placeholder="e.g. 174379">
                    @error('mpesa_short_code') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    Passkey
                    <input type="text" name="mpesa_passkey" value="{{ old('mpesa_passkey', $workspace->mpesa_passkey ?? '') }}">
                    @error('mpesa_passkey') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Consumer Key
                    <input type="text" name="mpesa_consumer_key" value="{{ old('mpesa_consumer_key', $workspace->mpesa_consumer_key ?? '') }}">
                    @error('mpesa_consumer_key') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Consumer Secret
                    <input type="text" name="mpesa_consumer_secret" value="{{ old('mpesa_consumer_secret', $workspace->mpesa_consumer_secret ?? '') }}">
                    @error('mpesa_consumer_secret') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                <label>
                    STK Callback URL (optional override)
                    <input type="text" name="mpesa_stk_callback_url" value="{{ old('mpesa_stk_callback_url', $workspace->mpesa_stk_callback_url ?? '') }}" placeholder="{{ $callbackUrl }}">
                    @error('mpesa_stk_callback_url') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    Default service charge for M-Pesa / reconciliation
                    <select name="mpesa_default_service_charge_id">
                        <option value="">None (require explicit mapping)</option>
                        @foreach ($serviceCharges as $charge)
                            <option value="{{ $charge->id }}" @selected((string) old('mpesa_default_service_charge_id', $workspace->mpesa_default_service_charge_id ?? '') === (string) $charge->id)>
                                {{ $charge->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('mpesa_default_service_charge_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">Save M-Pesa settings</button>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary">Open payments</a>
            </div>
        </form>
    </section>

    <section class="panel" style="border-color: #fee2e2; background: #fff7f7;">
        <div class="card-header">
            <div>
                <p class="eyebrow" style="color: #f87171;">Danger zone</p>
                <h3 style="margin: 0;">Close workspace</h3>
                <p class="muted">Temporarily disable resident access while keeping billing data intact.</p>
            </div>
            <button class="btn btn-primary" style="background: #ef4444; border: none;" disabled>Disable workspace</button>
        </div>
        <p class="muted" style="margin-top: 1rem;">
            Contact EstateAdmin support for permanent deletions. This safeguard protects invoice and payment history tied to
            your residents.
        </p>
    </section>
@endsection

@push('modals')
    <div class="modal" id="generateInvoicesModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <button class="modal-close" type="button" data-close-generate aria-label="Close">&times;</button>
            <h2 class="modal-title">Generate invoices</h2>
            <p class="muted" style="margin-bottom:1rem;">Select the target period and the service charge to bill every resident.</p>
            <form method="POST" action="{{ route('invoices.generate') }}" style="display:grid;gap:1rem;">
                @csrf
                <label>
                    <span>Service charge</span>
                    <select name="service_charge_id" id="invoiceChargeSelect" required>
                        <option value="">Select charge</option>
                        @forelse ($serviceCharges as $charge)
                            <option
                                value="{{ $charge->id }}"
                                data-due="{{ optional($charge->next_due_date)->format('Y-m-d') }}"
                                @selected((int) old('service_charge_id') === $charge->id)
                            >
                                {{ $charge->name }} (KES {{ number_format((float) $charge->amount, 2) }})
                            </option>
                        @empty
                            <option value="" disabled selected>No service charges available</option>
                        @endforelse
                    </select>
                    @error('service_charge_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <p class="muted" id="nextDueDatePreview">Select a charge to view its next invoice date.</p>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-generate>Cancel</button>
                    <button class="btn btn-primary" type="submit" {{ $serviceCharges->isEmpty() ? 'disabled' : '' }}>Generate</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const invoiceModal = document.getElementById('generateInvoicesModal');
        const invoiceOpenBtn = document.getElementById('openInvoiceModal');
        const invoiceCloseBtns = invoiceModal?.querySelectorAll('[data-close-generate]') ?? [];
        const chargeSelect = document.getElementById('invoiceChargeSelect');
        const duePreview = document.getElementById('nextDueDatePreview');

        const openInvoiceModal = () => {
            invoiceModal?.classList.add('open');
            invoiceModal?.setAttribute('aria-hidden', 'false');
        };

        const closeInvoiceModal = () => {
            invoiceModal?.classList.remove('open');
            invoiceModal?.setAttribute('aria-hidden', 'true');
        };

        invoiceOpenBtn?.addEventListener('click', openInvoiceModal);
        invoiceCloseBtns.forEach((btn) => btn.addEventListener('click', closeInvoiceModal));
        invoiceModal?.addEventListener('click', (event) => {
            if (event.target === invoiceModal) {
                closeInvoiceModal();
            }
        });

        const updateDuePreview = () => {
            if (!chargeSelect || !duePreview) return;
            const selected = chargeSelect.selectedOptions[0];
            if (selected?.dataset.due) {
                duePreview.textContent = `Next invoice date: ${selected.dataset.due}`;
            } else {
                duePreview.textContent = 'No next due date set for this charge.';
            }
        };

        chargeSelect?.addEventListener('change', updateDuePreview);
        updateDuePreview();

        @if ($errors->has('generate_invoices') || $errors->has('service_charge_id'))
            openInvoiceModal();
        @endif
    </script>
@endpush
