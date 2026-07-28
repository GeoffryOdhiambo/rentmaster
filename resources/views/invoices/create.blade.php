@extends('layouts.app')

@section('title', 'Create invoice - RentalMaster')
@section('page-breadcrumb', 'Invoices / Create')
@section('page-title', 'Create invoice')
@section('page-subtitle', 'Select a property, choose a tenant, then add rent, fixed charges, and variable bills.')

@section('content')
    @php
        $oldPropertyId = old('property_id', $selectedPropertyId ?? null);
        $oldResidentId = old('resident_id', $selectedResidentId ?? null);
    @endphp
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Invoice details</h2>
                <p class="muted">Fixed property charges load automatically. Variable bills can be added per tenant.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('invoices.index') }}">Back to invoices</a>
        </div>

        <form method="POST" action="{{ route('invoices.store') }}" id="invoiceForm" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf
            <div class="grid">
                <label>
                    <span>Property *</span>
                    <select name="property_id" required id="propertySelect">
                        <option value="">Select property...</option>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}" @selected((string) $oldPropertyId === (string) $property->id)>{{ $property->name }}</option>
                        @endforeach
                    </select>
                    <small class="muted">This controls which tenants and charges are available.</small>
                </label>
                <label>
                    <span>Tenant *</span>
                    <select name="resident_id" required id="residentSelect">
                        <option value="">Select tenant...</option>
                        @foreach ($residents as $resident)
                            <option
                                value="{{ $resident->id }}"
                                data-property-id="{{ $resident->unit?->property_id }}"
                                data-property-name="{{ $resident->unit?->property?->name }}"
                                data-unit-number="{{ $resident->unit?->unit_number }}"
                                data-unit-id="{{ $resident->unit?->id }}"
                                data-rent-amount="{{ $resident->amount ?: $resident->unit?->rent_amount }}"
                                @selected((string) $oldResidentId === (string) $resident->id)
                            >
                                {{ $resident->name }}{{ $resident->unit ? ' - ' . $resident->unit->unit_number : '' }}
                            </option>
                        @endforeach
                    </select>
                    <small class="muted">Only tenants in the selected property are shown.</small>
                    @error('resident_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>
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

            {{-- Pending utility readings notice --}}
            @if(($pendingUtilities ?? collect())->isNotEmpty())
            <div id="utilityNotice" style="display:none;background:#eff6ff;border:1px solid #bfdbfe;border-radius:6px;padding:0.85rem 1rem;font-size:0.83rem;color:#1e40af;">
                <strong>Pending utility readings will be added automatically:</strong>
                <ul id="utilityList" style="margin:0.4rem 0 0;padding-left:1.25rem;line-height:1.8;"></ul>
            </div>
            @endif

            <h3>Invoice items</h3>
            <div class="panel" id="itemsContainer" style="background:#fafafa;border:2px dashed #e2e8f0;">
                <!-- rows injected via JS -->
            </div>
            <div class="action-row">
                <button class="btn btn-secondary" type="button" id="loadDefaultsBtn">Load rent & fixed charges</button>
                <button class="btn btn-secondary" type="button" id="addItemBtn">+ Add variable/custom charge</button>
            </div>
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
                            <option
                                value="{{ $charge->id }}"
                                data-amount="{{ $charge->amount }}"
                                data-property-id="{{ $charge->property_id }}"
                                data-behavior="{{ $charge->charge_behavior ?? 'fixed' }}"
                            >
                                {{ $charge->property?->name }} - {{ $charge->name }} ({{ $charge->charge_behavior === 'variable' ? 'variable' : 'fixed' }})
                            </option>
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
        const loadDefaultsBtn = document.getElementById('loadDefaultsBtn');
        const propertySelect = document.getElementById('propertySelect');
        const residentSelect = document.getElementById('residentSelect');
        const template = document.getElementById('itemRowTemplate');
        const charges = @json($chargeOptions);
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

            const syncChargeOptions = () => {
                const propertyId = propertySelect?.value || residentSelect?.selectedOptions?.[0]?.dataset.propertyId || '';
                Array.from(chargeSelect.options).forEach((option) => {
                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }
                    option.hidden = propertyId === '' || option.dataset.propertyId !== propertyId;
                });
                if (chargeSelect.selectedOptions[0]?.hidden) {
                    chargeSelect.value = '';
                }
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
            syncChargeOptions();
            index++;
        }

        addBtn.addEventListener('click', () => addRow());

        function filterResidents() {
            const propertyId = propertySelect?.value || '';
            let selectedStillVisible = false;

            Array.from(residentSelect.options).forEach((option) => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                const matches = propertyId !== '' && option.dataset.propertyId === propertyId;
                option.hidden = !matches;
                if (option.selected && matches) {
                    selectedStillVisible = true;
                }
            });

            if (!selectedStillVisible && residentSelect.value) {
                residentSelect.value = '';
                container.innerHTML = '';
                index = 0;
                addRow();
            }
        }

        function loadDefaultLines() {
            const resident = residentSelect?.selectedOptions?.[0];
            if (!resident || !resident.value) return;

            if (propertySelect && !propertySelect.value && resident.dataset.propertyId) {
                propertySelect.value = resident.dataset.propertyId;
                filterResidents();
            }

            container.innerHTML = '';
            index = 0;

            const rentAmount = parseFloat(resident.dataset.rentAmount || 0);
            const unitNumber = resident.dataset.unitNumber || 'unit';
            const propertyId = resident.dataset.propertyId || '';

            if (rentAmount > 0) {
                addRow({
                    description: `Rent - ${unitNumber}`,
                    quantity: 1,
                    unit_price: rentAmount,
                });
            }

            charges
                .filter((charge) => String(charge.property_id) === String(propertyId) && (charge.charge_behavior || 'fixed') === 'fixed')
                .forEach((charge) => {
                    addRow({
                        service_charge_id: charge.id,
                        description: charge.name,
                        quantity: 1,
                        unit_price: charge.amount,
                    });
                });

            if (container.children.length === 0) {
                addRow();
            }
        }

        loadDefaultsBtn?.addEventListener('click', loadDefaultLines);
        propertySelect?.addEventListener('change', () => {
            filterResidents();
            if (residentSelect.value) {
                loadDefaultLines();
            }
        });
        residentSelect?.addEventListener('change', loadDefaultLines);

        // Show pending utility readings for the selected resident's unit
        const pendingUtilities = @json($pendingUtilities ?? []);

        const utilityNotice = document.getElementById('utilityNotice');
        const utilityList   = document.getElementById('utilityList');

        const updateUtilityNotice = () => {
            if (!utilityNotice || !utilityList) return;
            const unitId = residentSelect?.selectedOptions?.[0]?.dataset.unitId || '';
            const readings = unitId && pendingUtilities[unitId] ? pendingUtilities[unitId] : [];
            if (readings.length === 0) {
                utilityNotice.style.display = 'none';
                return;
            }
            utilityList.innerHTML = readings.map(r =>
                `<li>${r.utility_type.charAt(0).toUpperCase() + r.utility_type.slice(1)} — ${r.reading_date} (${parseFloat(r.units_consumed).toFixed(2)} units × KES ${parseFloat(r.rate_per_unit).toFixed(2)}) = <strong>KES ${parseFloat(r.amount).toFixed(2)}</strong></li>`
            ).join('');
            utilityNotice.style.display = 'block';
        };

        residentSelect?.addEventListener('change', updateUtilityNotice);
        updateUtilityNotice();

        const existing = @json(old('items', []));
        if (residentSelect?.value) {
            const selectedResident = residentSelect.selectedOptions[0];
            if (propertySelect && !propertySelect.value && selectedResident?.dataset.propertyId) {
                propertySelect.value = selectedResident.dataset.propertyId;
            }
        }
        filterResidents();
        if (existing.length > 0) {
            existing.forEach((item) => addRow(item));
        } else {
            loadDefaultLines();
            if (container.children.length === 0) {
                addRow();
            }
        }
    </script>
@endpush
