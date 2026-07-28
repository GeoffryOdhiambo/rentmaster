@extends('layouts.app')

@section('title', 'Service charges - RentalMaster')
@section('page-breadcrumb', 'Service charges / Update')
@section('page-title', 'Set your estate fees')
@section('page-subtitle', 'These values appear on sign-up, invoices, and reminders. Keep them in sync with the noticeboard.')

@section('content')
    <section class="card charge-library-card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Charge library</h2>
                <p class="muted">Existing fees that apply to residents and invoices.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="button" id="openNewCharge">+ Add service charge</button>
                <a class="btn btn-secondary" href="{{ route('residents.index') }}">&larr; Back to residents</a>
            </div>
        </div>

        @if (session('status'))
            <div style="margin-top:0.75rem;padding:0.85rem 1rem;border-radius:6px;background:#ecfdf5;color:#065f46;border-left:4px solid #34d399;">
                {{ session('status') }}
            </div>
        @endif

        @error('service_charge')
            <div class="alert" style="margin-top:0.75rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror

        @php $unlinkedCharges = $charges->whereNull('property_id'); @endphp
        @if($unlinkedCharges->count() > 0)
        <div style="margin-top:1rem;padding:0.9rem 1.1rem;border-radius:6px;background:#fffbeb;border-left:4px solid #f59e0b;display:flex;gap:0.75rem;align-items:flex-start;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            <div style="font-size:0.85rem;color:#92400e;">
                <strong>{{ $unlinkedCharges->count() }} service charge{{ $unlinkedCharges->count() > 1 ? 's are' : ' is' }} not linked to any property</strong>
                — when invoices are auto-generated this charge will apply to <em>all residents</em> in your account.
                Please edit each charge below and assign it to the correct property, or confirm it is intentionally global.
                <div style="margin-top:0.4rem;display:flex;flex-wrap:wrap;gap:0.3rem;">
                    @foreach($unlinkedCharges as $uc)
                    <span style="background:#fef3c7;padding:0.15rem 0.5rem;border-radius:4px;font-size:0.78rem;">{{ $uc->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <div class="charge-table-wrap" aria-label="Service charge list">
            <table class="charge-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Property</th>
                        <th>Behavior</th>
                        <th>Amount</th>
                        <th>Frequency</th>
                        <th>Next due</th>
                        <th>Penalty &amp; interest</th>
                        <th>Notes</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($charges as $charge)
                        <tr>
                            <td data-label="Name"><strong>{{ $charge->name }}</strong></td>
                            <td data-label="Property">{{ $charge->property?->name ?? 'Unassigned' }}</td>
                            <td data-label="Behavior">
                                <span class="status-badge {{ $charge->charge_behavior === 'variable' ? 'status-badge--vacant' : 'status-badge--occupied' }}">
                                    {{ $charge->behavior_label }}
                                </span>
                            </td>
                            <td data-label="Amount" class="charge-table__amount">KES {{ number_format((float) $charge->amount, 2) }}</td>
                            <td data-label="Frequency">{{ $charge->frequency_label }}</td>
                            <td data-label="Next due" class="charge-table__date">{{ optional($charge->next_due_date)->format('d M Y') ?? 'Not scheduled' }}</td>
                            <td data-label="Penalty &amp; interest" class="charge-table__meta">
                                @php
                                    $lateFeeLabel = $charge->late_fee_type
                                        ? ($charge->late_fee_type === 'percent'
                                            ? rtrim(rtrim(number_format((float) $charge->late_fee_value, 2), '0'), '.') . '%'
                                            : 'KES ' . number_format((float) $charge->late_fee_value, 2))
                                        : 'None';
                                    $interestLabel = (float) $charge->interest_rate > 0
                                        ? rtrim(rtrim(number_format((float) $charge->interest_rate, 2), '0'), '.') . '% / month'
                                        : 'None';
                                    $graceLabel = max((int) $charge->late_fee_grace_days, (int) $charge->interest_grace_days);
                                @endphp
                                <span>Late fee: {{ $lateFeeLabel }}</span>
                                <span>Interest: {{ $interestLabel }}</span>
                                <span>Grace: {{ $graceLabel }} day{{ $graceLabel === 1 ? '' : 's' }}</span>
                            </td>
                            <td data-label="Notes" class="muted charge-table__notes">{{ $charge->description ?? 'No notes yet.' }}</td>
                            <td data-label="Actions" class="charge-table__actions">
                                @php
                                    $chargePayload = $charge->only([
                                        'name',
                                        'property_id',
                                        'code',
                                        'amount',
                                        'charge_behavior',
                                        'frequency',
                                        'next_due_date',
                                        'description',
                                        'late_fee_type',
                                        'late_fee_value',
                                        'late_fee_grace_days',
                                        'interest_rate',
                                        'interest_grace_days',
                                    ]);
                                    $chargePayload['next_due_date'] = optional($charge->next_due_date)->toDateString();
                                @endphp
                                <button
                                    type="button"
                                    class="icon-button edit-charge"
                                    data-action="{{ route('charges.update', $charge) }}"
                                    data-destroy="{{ route('charges.destroy', $charge) }}"
                                    data-charge='@json($chargePayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)'
                                    title="Edit charge"
                                    aria-label="Edit {{ $charge->name }}"
                                >
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-state">No charges have been set up yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('modals')
    <div class="modal charge-modal" id="newChargeModal" aria-hidden="true">
        <div class="modal-panel charge-modal__panel" role="dialog" aria-modal="true">
            <div class="card-header charge-modal__header">
                <h3 style="margin:0;">Add service charge</h3>
                <button type="button" class="btn btn-secondary" data-close-modal>Close</button>
            </div>
            <form method="POST" action="{{ route('charges.store') }}" class="charge-form">
                @csrf
                <label>
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Property</span>
                    <select name="property_id" required>
                        <option value="">Select property</option>
                        @foreach (($properties ?? collect()) as $property)
                            <option value="{{ $property->id }}" @selected((string) old('property_id') === (string) $property->id)>{{ $property->name }}</option>
                        @endforeach
                    </select>
                    @error('property_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Internal code (optional)</span>
                    <input type="text" name="code" value="{{ old('code') }}">
                    @error('code') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Amount (KES)</span>
                    <input type="number" min="0" step="0.01" name="amount" value="{{ old('amount') }}" required>
                    @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Charge behavior</span>
                    <select name="charge_behavior" required>
                        @foreach ($behaviorOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('charge_behavior', 'fixed') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <small class="muted">Fixed charges load automatically on invoices. Variable charges are added per tenant.</small>
                    @error('charge_behavior') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Frequency</span>
                    <select name="frequency">
                        <option value="">Select frequency</option>
                        @foreach ($frequencyOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('frequency') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('frequency') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Next due date</span>
                    <input type="date" name="next_due_date" value="{{ old('next_due_date', now()->toDateString()) }}" required>
                    @error('next_due_date') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Description</span>
                    <textarea name="description" placeholder="Add public guidance or accounting notes">{{ old('description') }}</textarea>
                    @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Late fee type (optional)</span>
                        <select name="late_fee_type">
                            <option value="">No late fee</option>
                            @foreach (\App\Models\ServiceCharge::LATE_FEE_TYPES as $value => $label)
                                <option value="{{ $value }}" @selected(old('late_fee_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('late_fee_type') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Late fee value</span>
                        <input type="number" min="0" step="0.01" name="late_fee_value" value="{{ old('late_fee_value', 0) }}">
                        @error('late_fee_value') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Late fee grace (days)</span>
                        <input type="number" min="0" step="1" name="late_fee_grace_days" value="{{ old('late_fee_grace_days', 0) }}">
                        @error('late_fee_grace_days') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>
                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Interest rate (% per month)</span>
                        <input type="number" min="0" step="0.01" name="interest_rate" value="{{ old('interest_rate', 0) }}">
                        @error('interest_rate') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Interest grace (days)</span>
                        <input type="number" min="0" step="1" name="interest_grace_days" value="{{ old('interest_grace_days', 0) }}">
                        @error('interest_grace_days') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>
                <div class="charge-form__footer">
                    <button class="btn btn-primary" type="submit">Create charge</button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal charge-modal" id="editChargeModal" aria-hidden="true">
        <div class="modal-panel charge-modal__panel" role="dialog" aria-modal="true">
            <div class="card-header charge-modal__header">
                <h3 style="margin:0;">Edit service charge</h3>
                <button type="button" class="btn btn-secondary" data-close-edit>Close</button>
            </div>
            <form method="POST" id="editChargeForm" class="charge-form">
                @csrf
                @method('PUT')
                <label>
                    <span>Name</span>
                    <input type="text" name="name" required>
                </label>
                <label>
                    <span>Property</span>
                    <select name="property_id" required>
                        <option value="">Select property</option>
                        @foreach (($properties ?? collect()) as $property)
                            <option value="{{ $property->id }}">{{ $property->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span>Internal code</span>
                    <input type="text" name="code">
                </label>
                <label>
                    <span>Amount (KES)</span>
                    <input type="number" min="0" step="0.01" name="amount" required>
                </label>
                <label>
                    <span>Charge behavior</span>
                    <select name="charge_behavior" required>
                        @foreach ($behaviorOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <small class="muted">Fixed charges load automatically. Variable charges are added per tenant.</small>
                </label>
                <label>
                    <span>Frequency</span>
                    <select name="frequency">
                        <option value="">Select frequency</option>
                        @foreach ($frequencyOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span>Next due date</span>
                    <input type="date" name="next_due_date" required>
                </label>
                <label>
                    <span>Description</span>
                    <textarea name="description" placeholder="Add public guidance or accounting notes"></textarea>
                </label>
                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Late fee type (optional)</span>
                        <select name="late_fee_type">
                            <option value="">No late fee</option>
                            @foreach (\App\Models\ServiceCharge::LATE_FEE_TYPES as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span>Late fee value</span>
                        <input type="number" min="0" step="0.01" name="late_fee_value">
                    </label>
                    <label>
                        <span>Late fee grace (days)</span>
                        <input type="number" min="0" step="1" name="late_fee_grace_days">
                    </label>
                </div>
                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Interest rate (% per month)</span>
                        <input type="number" min="0" step="0.01" name="interest_rate">
                    </label>
                    <label>
                        <span>Interest grace (days)</span>
                        <input type="number" min="0" step="1" name="interest_grace_days">
                    </label>
                </div>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-edit>Cancel</button>
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
            </form>
            <form method="POST" id="deleteChargeForm" onsubmit="return confirm('Delete this service charge?');" class="charge-delete-form">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Delete service charge</button>
            </form>
        </div>
    </div>
@endpush

@push('styles')
    <style>
        .charge-table-wrap {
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

        .charge-table-wrap::-webkit-scrollbar {
            height: 10px;
        }

        .charge-table-wrap::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 999px;
        }

        .charge-table-wrap::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        .charge-table {
            width: max-content;
            min-width: 900px;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .charge-library-card {
            min-width: 0;
            overflow: hidden;
        }

        .charge-table th {
            padding: 0.85rem 1rem;
            background: #f8fafc;
            color: #5b6f8d;
            font-size: 0.75rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .charge-table td {
            padding: 0.95rem 1rem;
            vertical-align: middle;
            line-height: 1.35;
        }

        .charge-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .charge-table th:nth-child(1),
        .charge-table td:nth-child(1) {
            min-width: 120px;
        }

        .charge-table th:nth-child(2),
        .charge-table td:nth-child(2) {
            min-width: 135px;
        }

        .charge-table th:nth-child(3),
        .charge-table td:nth-child(3) {
            min-width: 190px;
        }

        .charge-table th:nth-child(7),
        .charge-table td:nth-child(7) {
            min-width: 170px;
        }

        .charge-table th:nth-child(8),
        .charge-table td:nth-child(8) {
            min-width: 190px;
        }

        .charge-table__amount,
        .charge-table__date {
            white-space: nowrap;
        }

        .charge-table__meta {
            color: #53657f;
            font-size: 0.9rem;
        }

        .charge-table__meta span {
            display: block;
            white-space: nowrap;
        }

        .charge-table__notes {
            max-width: 240px;
        }

        .charge-table__actions {
            text-align: right;
            white-space: nowrap;
            width: 80px;
        }

        .charge-modal {
            align-items: flex-start;
            overflow-y: auto;
            padding: 1.25rem;
        }

        .charge-modal__panel {
            width: min(760px, 100%);
            max-height: calc(100vh - 2.5rem);
            padding: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border-radius: 18px;
        }

        .charge-modal__header {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 1rem 1.2rem;
            border-bottom: 1px solid #e2e8f0;
            background: #fff;
        }

        .charge-form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.9rem 1rem;
            padding: 1.1rem 1.2rem;
            overflow-y: auto;
        }

        .charge-form > label:has(textarea),
        .charge-form > .grid,
        .charge-form > .modal-actions,
        .charge-form__footer {
            grid-column: 1 / -1;
        }

        .charge-form textarea {
            min-height: 86px;
        }

        .charge-form .modal-actions,
        .charge-form__footer {
            position: sticky;
            bottom: 0;
            margin: 0 -1.2rem -1.1rem;
            padding: 0.9rem 1.2rem;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 0.7rem;
        }

        .charge-delete-form {
            padding: 0.85rem 1.2rem 1.1rem;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        @media (max-width: 700px) {
            .charge-table {
                min-width: 860px;
            }

            .charge-table thead {
                display: table-header-group;
            }

            .charge-table tbody tr {
                display: table-row;
                box-shadow: none;
                padding: 0;
            }

            .charge-table tbody td {
                display: table-cell;
                padding: 0.9rem 1rem;
                border-bottom: 1px solid #e2e8f0;
            }

            .charge-table tbody td::before {
                content: none;
            }

            .charge-modal {
                padding: 0.6rem;
            }

            .charge-modal__panel {
                max-height: calc(100vh - 1.2rem);
            }

            .charge-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        const newChargeModal = document.getElementById('newChargeModal');
        const openNewChargeBtn = document.getElementById('openNewCharge');
        const closeButtons = document.querySelectorAll('[data-close-modal]');
        const editChargeModal = document.getElementById('editChargeModal');
        const editChargeForm = document.getElementById('editChargeForm');
        const deleteChargeForm = document.getElementById('deleteChargeForm');
        const editCloseButtons = document.querySelectorAll('[data-close-edit]');

        const open = (target) => {
            target?.classList.add('open');
            target?.setAttribute('aria-hidden', 'false');
        };
        const close = (target) => {
            target?.classList.remove('open');
            target?.setAttribute('aria-hidden', 'true');
        };

        openNewChargeBtn?.addEventListener('click', () => open(newChargeModal));

        closeButtons.forEach((btn) => btn.addEventListener('click', () => {
            close(newChargeModal);
        }));

        newChargeModal?.addEventListener('click', (event) => {
            if (event.target === newChargeModal) {
                close(newChargeModal);
            }
        });

        const field = (form, name) => form?.elements?.namedItem?.(name) ?? form?.querySelector?.(`[name="${name}"]`);

        const populateSelect = (select, value) => {
            if (!select) return;
            Array.from(select.options).forEach((option) => {
                option.selected = option.value === (value ?? '');
            });
        };

        const openEditModal = (button) => {
            if (!button || !editChargeModal || !editChargeForm) return;
            let payload = {};
            try {
                payload = JSON.parse(button.dataset.charge || '{}');
            } catch (error) {
                console.error('Failed to parse charge payload', error, button.dataset.charge);
                alert('Could not open this charge for editing. Please refresh and try again.');
                return;
            }
            editChargeForm.action = button.dataset.action;
            if (deleteChargeForm) deleteChargeForm.action = button.dataset.destroy;
            const nameInput = field(editChargeForm, 'name');
            const propertySelect = field(editChargeForm, 'property_id');
            const codeInput = field(editChargeForm, 'code');
            const amountInput = field(editChargeForm, 'amount');
            const behaviorSelect = field(editChargeForm, 'charge_behavior');
            const nextDueDateInput = field(editChargeForm, 'next_due_date');
            const descriptionInput = field(editChargeForm, 'description');
            const frequencySelect = field(editChargeForm, 'frequency');
            const lateFeeTypeSelect = field(editChargeForm, 'late_fee_type');
            const lateFeeValueInput = field(editChargeForm, 'late_fee_value');
            const lateFeeGraceInput = field(editChargeForm, 'late_fee_grace_days');
            const interestRateInput = field(editChargeForm, 'interest_rate');
            const interestGraceInput = field(editChargeForm, 'interest_grace_days');

            if (nameInput) nameInput.value = payload.name || '';
            populateSelect(propertySelect, String(payload.property_id || ''));
            if (codeInput) codeInput.value = payload.code || '';
            if (amountInput) amountInput.value = payload.amount ?? '';
            populateSelect(behaviorSelect, payload.charge_behavior || 'fixed');
            if (nextDueDateInput) nextDueDateInput.value = payload.next_due_date ? payload.next_due_date.substring(0, 10) : '';
            if (descriptionInput) descriptionInput.value = payload.description || '';
            populateSelect(frequencySelect, payload.frequency || '');
            populateSelect(lateFeeTypeSelect, payload.late_fee_type || '');
            if (lateFeeValueInput) lateFeeValueInput.value = payload.late_fee_value ?? 0;
            if (lateFeeGraceInput) lateFeeGraceInput.value = payload.late_fee_grace_days ?? 0;
            if (interestRateInput) interestRateInput.value = payload.interest_rate ?? 0;
            if (interestGraceInput) interestGraceInput.value = payload.interest_grace_days ?? 0;
            open(editChargeModal);
        };

        document.querySelectorAll('.edit-charge').forEach((button) => {
            button.addEventListener('click', () => openEditModal(button));
        });

        editCloseButtons.forEach((btn) => btn.addEventListener('click', () => close(editChargeModal)));

        editChargeModal?.addEventListener('click', (event) => {
            if (event.target === editChargeModal) {
                close(editChargeModal);
            }
        });

        @if ($errors->any())
            open(newChargeModal);
        @endif
    </script>
@endpush
