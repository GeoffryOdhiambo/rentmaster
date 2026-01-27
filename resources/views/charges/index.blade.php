@extends('layouts.app')

@section('title', 'Service charges - EstateAdmin')
@section('page-breadcrumb', 'Service charges / Update')
@section('page-title', 'Set your estate fees')
@section('page-subtitle', 'These values appear on sign-up, invoices, and reminders. Keep them in sync with the noticeboard.')

@section('content')
    <section class="card">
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
            <div style="margin-top:0.75rem;padding:0.85rem 1rem;border-radius:12px;background:#ecfdf5;color:#065f46;border-left:4px solid #34d399;">
                {{ session('status') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Name</th>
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
                        <td data-label="Name">{{ $charge->name }}</td>
                        <td data-label="Amount">KES {{ number_format((float) $charge->amount, 2) }}</td>
                        <td data-label="Frequency">{{ $charge->frequency_label }}</td>
                        <td data-label="Next due">{{ optional($charge->next_due_date)->format('d M Y') ?? 'Not scheduled' }}</td>
                        <td data-label="Penalty &amp; interest">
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
                            <div class="muted">Late fee: {{ $lateFeeLabel }}</div>
                            <div class="muted">Interest: {{ $interestLabel }}</div>
                            <div class="muted">Grace: {{ $graceLabel }} day{{ $graceLabel === 1 ? '' : 's' }}</div>
                        </td>
                        <td data-label="Notes" class="muted">{{ $charge->description ?? 'No notes yet.' }}</td>
                        <td data-label="Actions" style="text-align:right;">
                            @php
                                $chargePayload = $charge->only([
                                    'name',
                                    'code',
                                    'amount',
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
                                class="btn btn-secondary btn-sm edit-charge"
                                data-action="{{ route('charges.update', $charge) }}"
                                data-charge='@json($chargePayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)'
                            >
                                Edit
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No charges have been set up yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection

@push('modals')
    <div class="modal" id="newChargeModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <div class="card-header" style="padding:0;margin-bottom:1rem;">
                <h3 style="margin:0;">Add custom service charge</h3>
                <button type="button" class="btn btn-secondary" data-close-modal>Close</button>
            </div>
            <form method="POST" action="{{ route('charges.store') }}" style="display:grid;gap:1rem;">
                @csrf
                <label>
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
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
                <div style="text-align:right;">
                    <button class="btn btn-primary" type="submit">Create charge</button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal" id="editChargeModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <div class="card-header" style="padding:0;margin-bottom:1rem;">
                <h3 style="margin:0;">Edit service charge</h3>
                <button type="button" class="btn btn-secondary" data-close-edit>Close</button>
            </div>
            <form method="POST" id="editChargeForm" style="display:grid;gap:1rem;">
                @csrf
                @method('PUT')
                <label>
                    <span>Name</span>
                    <input type="text" name="name" required>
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
                <div style="text-align:right;">
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const newChargeModal = document.getElementById('newChargeModal');
        const openNewChargeBtn = document.getElementById('openNewCharge');
        const closeButtons = document.querySelectorAll('[data-close-modal]');
        const editChargeModal = document.getElementById('editChargeModal');
        const editChargeForm = document.getElementById('editChargeForm');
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
            const nameInput = field(editChargeForm, 'name');
            const codeInput = field(editChargeForm, 'code');
            const amountInput = field(editChargeForm, 'amount');
            const nextDueDateInput = field(editChargeForm, 'next_due_date');
            const descriptionInput = field(editChargeForm, 'description');
            const frequencySelect = field(editChargeForm, 'frequency');
            const lateFeeTypeSelect = field(editChargeForm, 'late_fee_type');
            const lateFeeValueInput = field(editChargeForm, 'late_fee_value');
            const lateFeeGraceInput = field(editChargeForm, 'late_fee_grace_days');
            const interestRateInput = field(editChargeForm, 'interest_rate');
            const interestGraceInput = field(editChargeForm, 'interest_grace_days');

            if (nameInput) nameInput.value = payload.name || '';
            if (codeInput) codeInput.value = payload.code || '';
            if (amountInput) amountInput.value = payload.amount ?? '';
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
