@extends('layouts.app')

@section('title', 'Create invoice - EstateAdmin')
@section('page-breadcrumb', 'Invoices / Create')
@section('page-title', 'Create invoice')
@section('page-subtitle', 'Send a request for registration, annual dues, or the war chest.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Invoice details</h2>
                <p class="muted">Select a resident, set key dates, and add line items.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('invoices.index') }}">Back to invoices</a>
        </div>

        <form method="POST" action="{{ route('invoices.store') }}" id="invoiceForm" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf
            <label>
                <span>Resident *</span>
                <select name="resident_id" required>
                    <option value="">Select resident…</option>
                    @foreach ($residents as $resident)
                        <option value="{{ $resident->id }}" @selected(old('resident_id') == $resident->id)>{{ $resident->name }}</option>
                    @endforeach
                </select>
                @error('resident_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>
            <div class="grid">
                <label>
                    <span>Issue date *</span>
                    <input type="date" name="issue_date" value="{{ old('issue_date', now()->toDateString()) }}" required>
                    @error('issue_date') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Due date</span>
                    <input type="date" name="due_date" value="{{ old('due_date') }}">
                    @error('due_date') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>
            <label>
                <span>Notes (optional)</span>
                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Instructions for the resident">
            </label>

            <h3>Invoice items</h3>
            <div class="panel" id="itemsContainer" style="background:#fafafa;border:2px dashed #e2e8f0;">
                <!-- rows injected via JS -->
            </div>
            <button class="btn btn-secondary" type="button" id="addItemBtn">+ Add line item</button>
            @error('items') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            @error('items.*.description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror

            <div style="text-align:right;margin-top:1rem;">
                <button class="btn btn-primary" type="submit">Save invoice</button>
            </div>
        </form>
    </section>

    <template id="itemRowTemplate">
        <div class="panel" style="display:grid;gap:0.5rem;background:#fff;border:1px solid #e2e8f0;">
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <label style="flex:2;">
                    <span>Description *</span>
                    <input type="text" data-field="description" required>
                </label>
                <label style="flex:1;">
                    <span>Service charge</span>
                    <select data-field="service_charge_id">
                        <option value="">Custom</option>
                        @foreach ($charges as $charge)
                            <option value="{{ $charge->id }}" data-amount="{{ $charge->amount }}">{{ $charge->name }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <div class="grid">
                <label>
                    <span>Quantity</span>
                    <input type="number" min="0.01" step="0.01" value="1" data-field="quantity">
                </label>
                <label>
                    <span>Unit price (KES)</span>
                    <input type="number" min="0" step="0.01" value="0" data-field="unit_price">
                </label>
                <label>
                    <span>Line total</span>
                    <input type="number" step="0.01" value="0" data-field="line_total" disabled>
                </label>
            </div>
            <button type="button" class="btn btn-secondary" data-action="remove">Remove</button>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        const container = document.getElementById('itemsContainer');
        const addBtn = document.getElementById('addItemBtn');
        const template = document.getElementById('itemRowTemplate');
        let index = 0;

        function formatName(field) {
            return `items[${index}][${field}]`;
        }

        function addRow(values = {}) {
            const clone = template.content.cloneNode(true);
            const wrapper = clone.querySelector('.panel');
            const description = clone.querySelector('[data-field="description"]');
            const chargeSelect = clone.querySelector('[data-field="service_charge_id"]');
            const quantity = clone.querySelector('[data-field="quantity"]');
            const unitPrice = clone.querySelector('[data-field="unit_price"]');
            const lineTotal = clone.querySelector('[data-field="line_total"]');

            description.name = formatName('description');
            chargeSelect.name = formatName('service_charge_id');
            quantity.name = formatName('quantity');
            unitPrice.name = formatName('unit_price');

            description.value = values.description || '';
            chargeSelect.value = values.service_charge_id || '';
            quantity.value = values.quantity || 1;
            unitPrice.value = values.unit_price || 0;
            lineTotal.value = (quantity.value * unitPrice.value).toFixed(2);

            const recalc = () => {
                lineTotal.value = (parseFloat(quantity.value || 0) * parseFloat(unitPrice.value || 0)).toFixed(2);
            };

            quantity.addEventListener('input', recalc);
            unitPrice.addEventListener('input', recalc);
            chargeSelect.addEventListener('change', () => {
                const option = chargeSelect.selectedOptions[0];
                if (option?.dataset.amount) {
                    unitPrice.value = option.dataset.amount;
                    recalc();
                }
                if (!description.value && option?.textContent) {
                    description.value = option.textContent.trim();
                }
            });

            clone.querySelector('[data-action="remove"]').addEventListener('click', () => {
                wrapper.remove();
            });

            container.appendChild(clone);
            index++;
        }

        addBtn.addEventListener('click', () => addRow());

        const existing = @json(old('items', []));
        if (existing.length > 0) {
            existing.forEach((item) => addRow(item));
        } else {
            addRow();
        }
    </script>
@endpush
