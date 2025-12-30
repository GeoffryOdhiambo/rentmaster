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

        <table style="width:100%;border-collapse:collapse;margin-top:1rem;">
            <thead style="background:#f8fafc;text-transform:uppercase;font-size:0.8rem;letter-spacing:0.05em;color:#94a3b8;">
                <tr>
                    <th style="padding:0.75rem;text-align:left;">Name</th>
                    <th style="padding:0.75rem;text-align:left;">Amount</th>
                    <th style="padding:0.75rem;text-align:left;">Frequency</th>
                    <th style="padding:0.75rem;text-align:left;">Next due</th>
                    <th style="padding:0.75rem;text-align:left;">Notes</th>
                    <th style="padding:0.75rem;text-align:left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($charges as $charge)
                    <tr>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;">{{ $charge->name }}</td>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;">KES {{ number_format((float) $charge->amount, 2) }}</td>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;">{{ $charge->frequency_label }}</td>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;">{{ optional($charge->next_due_date)->format('d M Y') ?? 'Not scheduled' }}</td>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;" class="muted">{{ $charge->description ?? 'No notes yet.' }}</td>
                        <td style="padding:0.75rem;border-bottom:1px solid #eef1f6;">
                            @php
                                $chargePayload = $charge->only(['name', 'code', 'amount', 'frequency', 'next_due_date', 'description']);
                            @endphp
                            <button
                                type="button"
                                class="btn btn-secondary edit-charge"
                                data-action="{{ route('charges.update', $charge) }}"
                                data-charge="{{ e(json_encode($chargePayload)) }}"
                            >
                                Edit
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:1rem;text-align:center;color:#94a3b8;">No charges have been set up yet.</td>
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
            const payload = JSON.parse(button.dataset.charge || '{}');
            editChargeForm.action = button.dataset.action;
            const nameInput = field(editChargeForm, 'name');
            const codeInput = field(editChargeForm, 'code');
            const amountInput = field(editChargeForm, 'amount');
            const nextDueDateInput = field(editChargeForm, 'next_due_date');
            const descriptionInput = field(editChargeForm, 'description');
            const frequencySelect = field(editChargeForm, 'frequency');

            if (nameInput) nameInput.value = payload.name || '';
            if (codeInput) codeInput.value = payload.code || '';
            if (amountInput) amountInput.value = payload.amount ?? '';
            if (nextDueDateInput) nextDueDateInput.value = payload.next_due_date ? payload.next_due_date.substring(0, 10) : '';
            if (descriptionInput) descriptionInput.value = payload.description || '';
            populateSelect(frequencySelect, payload.frequency || '');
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
