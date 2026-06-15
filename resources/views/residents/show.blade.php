@extends('layouts.app')

@section('title', $resident->name . ' - Resident profile')
@section('page-breadcrumb', 'Residents / Profile')
@section('page-title', $resident->name)
@section('page-subtitle', 'Plot ' . ($resident->plot_number ?? 'N/A') . ' - Mobile ' . ($resident->mobile_number ?? 'N/A') . ' - Alt ' . ($resident->alternative_phone ?? 'N/A'))

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Snapshot</h2>
                <p class="muted">Email {{ $resident->email ?? 'N/A' }} - Mobile {{ $resident->mobile_number ?? 'N/A' }} - Alt {{ $resident->alternative_phone ?? 'N/A' }}</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="button" id="openEditResident">Edit resident</button>
                @if ($resident->unit)
                    <a class="btn btn-secondary" href="{{ route('invoices.create', ['property_id' => $resident->unit->property_id, 'resident_id' => $resident->id]) }}">Create invoice</a>
                @endif
                <a class="btn btn-secondary" href="{{ route('residents.index') }}">Back to register</a>
                <a class="btn btn-secondary" href="{{ route('payments.index') }}">Log payment</a>
                <a class="btn btn-secondary" href="{{ route('invoices.index', ['resident_id' => $resident->id]) }}">Resident invoices</a>
                <a class="btn btn-secondary" href="{{ route('charges.index') }}">Service charges</a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert" style="margin-top:1rem;">{{ session('status') }}</div>
        @endif

        <div class="grid" style="margin-top:1rem;">
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Email</div>
                <strong>{{ $resident->email ?? 'N/A' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Mobile</div>
                <strong>{{ $resident->mobile_number ?? 'N/A' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Alternative phone</div>
                <strong>{{ $resident->alternative_phone ?? 'N/A' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Category</div>
                <strong>{{ $resident->category->name ?? 'Uncategorized' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">ID number</div>
                <strong>{{ $resident->id_number ?? 'N/A' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Property</div>
                <strong>{{ $resident->unit?->property?->name ?? 'N/A' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Unit</div>
                <strong>{{ $resident->unit?->unit_number ?? 'N/A' }}</strong>
                @if ($resident->unit)
                    <p class="muted" style="margin:0.25rem 0 0;">{{ ucfirst($resident->unit->occupancy_status) }}</p>
                @endif
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Tenant rent</div>
                <strong>KES {{ number_format((float) $resident->amount, 2) }}</strong>
                @if ($resident->unit)
                    <p class="muted" style="margin:0.25rem 0 0;">Unit rent: KES {{ number_format((float) $resident->unit->rent_amount, 2) }}</p>
                @endif
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Charge summary</h2>
                <p class="muted">Compare expected amounts vs total paid so far.</p>
            </div>
            <span class="tag" style="background:#f1f5f9;color:#475569;">{{ $charges->count() }} items</span>
        </div>
        <div style="display:grid;gap:0.8rem;margin-top:1rem;">
            @forelse ($charges as $charge)
                @php $paid = $totalsByCharge->get($charge->id, 0); @endphp
                <div class="panel" style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                    <div>
                        <strong>{{ $charge->name }}</strong>
                        <p class="muted" style="margin:0;">{{ $charge->frequency }}</p>
                    </div>
                    <div style="text-align:right;">
                        <div>KES {{ number_format($paid, 2) }} / {{ number_format((float) $charge->amount, 2) }}</div>
                        <p class="muted" style="margin:0;">{{ $charge->description }}</p>
                    </div>
                </div>
            @empty
                <p class="muted">No service charges configured yet.</p>
            @endforelse
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Payment history</h2>
                <p class="muted">{{ $payments->count() }} records</p>
            </div>
            <span class="tag" style="background:#f1f5f9;color:#475569;">KES {{ number_format($payments->sum('amount'), 2) }} paid</span>
        </div>
        @if ($payments->isEmpty())
            <p class="empty-state">No payments recorded for this resident.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Charge</th>
                            <th>Amount</th>
                            <th>Reference</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td data-label="Date">{{ optional($payment->paid_on)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Charge">{{ $payment->serviceCharge->name ?? '-' }}</td>
                                <td data-label="Amount">KES {{ number_format($payment->amount, 2) }}</td>
                                <td data-label="Reference">{{ $payment->reference ?? $payment->method ?? '-' }}</td>
                                <td data-label="Notes">{{ $payment->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('modals')
    <div class="modal" id="editResidentModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="editResidentTitle">
            <button class="modal-close" type="button" data-close-edit aria-label="Close edit resident modal">&times;</button>
            <h2 class="modal-title" id="editResidentTitle">Edit resident</h2>

            <form method="POST" action="{{ route('residents.update', $resident) }}" style="display:grid;gap:0.9rem;">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="{{ route('residents.show', $resident) }}">

                <label>
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name', $resident->name) }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Plot number</span>
                        <input type="text" name="plot_number" value="{{ old('plot_number', $resident->plot_number) }}">
                        @error('plot_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Category</span>
                        <select name="resident_category_id">
                            <option value="">Uncategorized</option>
                            @foreach (($categories ?? collect()) as $category)
                                <option value="{{ $category->id }}" {{ (string) old('resident_category_id', $resident->resident_category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('resident_category_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Mobile</span>
                        <input type="text" name="mobile_number" value="{{ old('mobile_number', $resident->mobile_number) }}">
                        @error('mobile_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Alternative phone</span>
                        <input type="text" name="alternative_phone" value="{{ old('alternative_phone', $resident->alternative_phone) }}">
                        @error('alternative_phone') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Email</span>
                        <input type="email" name="email" value="{{ old('email', $resident->email) }}">
                        @error('email') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>ID number</span>
                        <input type="text" name="id_number" value="{{ old('id_number', $resident->id_number) }}">
                        @error('id_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Property</span>
                        <select name="property_id" data-edit-property-select>
                            <option value="">Select property</option>
                            @foreach (($properties ?? collect()) as $property)
                                <option value="{{ $property->id }}" @selected((string) old('property_id', $resident->unit?->property_id) === (string) $property->id)>{{ $property->name }}</option>
                            @endforeach
                        </select>
                        <small class="muted">Changing property will show vacant units in that property.</small>
                    </label>
                    <label>
                        <span>Unit</span>
                        <select name="property_unit_id" data-edit-unit-select>
                            <option value="">No unit selected / resident vacated</option>
                            @foreach (($availableUnits ?? collect()) as $unit)
                                <option
                                    value="{{ $unit->id }}"
                                    data-property-id="{{ $unit->property_id }}"
                                    data-unit-number="{{ $unit->unit_number }}"
                                    data-rent-amount="{{ $unit->rent_amount }}"
                                    @selected((string) old('property_unit_id', $resident->property_unit_id) === (string) $unit->id)
                                >
                                    {{ $unit->property?->name }} - {{ $unit->unit_number }}{{ $unit->id === $resident->property_unit_id ? ' (current)' : '' }}{{ $unit->type ? ' - ' . $unit->type : '' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="muted">Choose no unit to mark the current house as vacant.</small>
                        @error('property_unit_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label>
                    <span>Tenant rent</span>
                    <input
                        type="number"
                        name="amount"
                        value="{{ old('amount', $resident->amount) }}"
                        step="0.01"
                        min="0"
                        data-edit-tenant-rent-input
                    >
                    <small class="muted">Use the unit rent, or edit this amount for a special tenant rate.</small>
                    @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-edit>Cancel</button>
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const editModal = document.getElementById('editResidentModal');
        const openEditBtn = document.getElementById('openEditResident');
        const closeButtons = editModal?.querySelectorAll('[data-close-edit]') ?? [];

        const open = (target) => {
            target?.classList.add('open');
            target?.setAttribute('aria-hidden', 'false');
        };

        const close = (target) => {
            target?.classList.remove('open');
            target?.setAttribute('aria-hidden', 'true');
        };

        openEditBtn?.addEventListener('click', () => open(editModal));
        closeButtons.forEach((btn) => btn.addEventListener('click', () => close(editModal)));

        editModal?.addEventListener('click', (event) => {
            if (event.target === editModal) {
                close(editModal);
            }
        });

        @if (request()->boolean('edit') || $errors->any())
            open(editModal);
        @endif

        (() => {
            const propertySelect = document.querySelector('[data-edit-property-select]');
            const unitSelect = document.querySelector('[data-edit-unit-select]');
            const plotInput = document.querySelector('#editResidentModal input[name="plot_number"]');
            const rentInput = document.querySelector('[data-edit-tenant-rent-input]');

            if (!propertySelect || !unitSelect) return;

            const syncRentFromUnit = (force = false) => {
                const option = unitSelect.selectedOptions[0];
                if (!rentInput || !option?.dataset.rentAmount) return;

                if (force || rentInput.value.trim() === '') {
                    rentInput.value = Number(option.dataset.rentAmount).toFixed(2);
                }
            };

            const syncUnits = () => {
                const selectedPropertyId = propertySelect.value;
                let selectedOptionIsVisible = true;

                Array.from(unitSelect.options).forEach((option) => {
                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    const isVisible = selectedPropertyId !== '' && option.dataset.propertyId === selectedPropertyId;
                    option.hidden = !isVisible;
                    if (option.selected && !isVisible) selectedOptionIsVisible = false;
                });

                if (!selectedOptionIsVisible) {
                    unitSelect.value = '';
                }
            };

            const selectedUnit = unitSelect.selectedOptions[0];
            if (!propertySelect.value && selectedUnit?.dataset.propertyId) {
                propertySelect.value = selectedUnit.dataset.propertyId;
            }

            propertySelect.addEventListener('change', syncUnits);
            unitSelect.addEventListener('change', () => {
                const option = unitSelect.selectedOptions[0];
                if (option?.dataset.unitNumber && plotInput && plotInput.value.trim() === '') {
                    plotInput.value = option.dataset.unitNumber;
                }
                syncRentFromUnit(true);
            });

            syncUnits();
        })();
    </script>
@endpush
