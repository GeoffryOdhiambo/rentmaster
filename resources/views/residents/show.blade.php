@extends('layouts.app')

@section('title', $resident->name . ' - Resident profile')
@section('page-breadcrumb', 'Residents / Profile')
@section('page-title', $resident->name)
@section('page-subtitle', 'Plot ' . ($resident->plot_number ?? 'N/A') . ' - Mobile ' . ($resident->mobile_number ?? 'N/A') . ' - Alt ' . ($resident->alternative_phone ?? 'N/A'))

@section('content')
    @php
        $statusColors = ['active'=>'background:#d1fae5;color:#065f46;','vacated'=>'background:#f1f5f9;color:#475569;','blacklisted'=>'background:#fee2e2;color:#991b1b;'];
        $residentStatus = $resident->status ?? 'active';
        $statusStyle = $statusColors[$residentStatus] ?? $statusColors['active'];
    @endphp

    @if($residentStatus === 'blacklisted')
    <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;padding:0.9rem 1.2rem;margin-bottom:1rem;display:flex;align-items:center;gap:0.7rem;">
        <span style="font-size:1.2rem;">⛔</span>
        <div>
            <strong style="color:#991b1b;">Blacklisted Resident</strong>
            <p style="margin:0;color:#b91c1c;font-size:0.9rem;">This resident is blacklisted and cannot be assigned to a unit.</p>
        </div>
    </div>
    @endif

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Snapshot</h2>
                <p class="muted">Email {{ $resident->email ?? 'N/A' }} - Mobile {{ $resident->mobile_number ?? 'N/A' }} - Alt {{ $resident->alternative_phone ?? 'N/A' }}</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                <span style="{{ $statusStyle }}padding:0.25rem 0.75rem;border-radius:999px;font-size:0.75rem;font-weight:700;text-transform:uppercase;">{{ \App\Models\Resident::STATUSES[$residentStatus] ?? ucfirst($residentStatus) }}</span>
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

    {{-- DEPOSIT SUMMARY --}}
    @php
        $depositExpected = (float) ($resident->deposit_amount ?? 0)
            ?: (float) ($resident->leases()->latest()->first()?->deposit_amount ?? 0);
        $depositPaid     = $payments->where('type', 'deposit')->sum('amount');
        $depositRefunded = $payments->where('type', 'refund')->sum('amount');
        $depositBalance  = $depositExpected - $depositPaid;
    @endphp
    @if($depositExpected > 0)
    <section class="card" style="border-left:4px solid #0ea5e9;">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Deposit</h2>
                <p class="muted">Security deposit tracking</p>
            </div>
            @if($depositBalance <= 0)
                <span style="background:#d1fae5;color:#065f46;padding:0.3rem 0.85rem;border-radius:999px;font-size:0.78rem;font-weight:700;">Fully Paid</span>
            @else
                <span style="background:#fef3c7;color:#92400e;padding:0.3rem 0.85rem;border-radius:999px;font-size:0.78rem;font-weight:700;">KES {{ number_format($depositBalance, 2) }} Outstanding</span>
            @endif
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-top:1rem;">
            <div class="panel" style="text-align:center;">
                <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:0.3rem;">Expected</div>
                <div style="font-size:1.2rem;font-weight:700;color:#0f172a;">KES {{ number_format($depositExpected, 2) }}</div>
            </div>
            <div class="panel" style="text-align:center;">
                <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:0.3rem;">Received</div>
                <div style="font-size:1.2rem;font-weight:700;color:#10b981;">KES {{ number_format($depositPaid, 2) }}</div>
            </div>
            <div class="panel" style="text-align:center;">
                <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:0.3rem;">Balance</div>
                <div style="font-size:1.2rem;font-weight:700;color:{{ $depositBalance > 0 ? '#f59e0b' : '#10b981' }};">KES {{ number_format(max(0, $depositBalance), 2) }}</div>
            </div>
            @if($depositRefunded > 0)
            <div class="panel" style="text-align:center;">
                <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#94a3b8;margin-bottom:0.3rem;">Refunded</div>
                <div style="font-size:1.2rem;font-weight:700;color:#ef4444;">KES {{ number_format($depositRefunded, 2) }}</div>
            </div>
            @endif
        </div>
    </section>
    @endif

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
                            <th>Type</th>
                            <th>Charge</th>
                            <th>Amount</th>
                            <th>Reference</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            @php
                                $tc2 = ['rent'=>'background:#dbeafe;color:#1e40af;','deposit'=>'background:#d1fae5;color:#065f46;','refund'=>'background:#fee2e2;color:#991b1b;','other'=>'background:#f1f5f9;color:#475569;'];
                                $ts  = $tc2[$payment->type ?? 'rent'] ?? $tc2['other'];
                            @endphp
                            <tr>
                                <td data-label="Date">{{ optional($payment->paid_on)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Type"><span style="{{ $ts }}padding:0.15rem 0.5rem;border-radius:999px;font-size:0.7rem;font-weight:700;">{{ \App\Models\Payment::TYPES[$payment->type ?? 'rent'] ?? ucfirst($payment->type) }}</span></td>
                                <td data-label="Charge">{{ $payment->serviceCharge?->name ?? '-' }}</td>
                                <td data-label="Amount">KES {{ number_format($payment->amount, 2) }}</td>
                                <td data-label="Reference">{{ $payment->reference ?? $payment->method ?? '-' }}</td>
                                <td data-label="Notes">{{ $payment->notes ?? '-' }}{{ $payment->deductions_notes ? ' | Deductions: ' . $payment->deductions_notes : '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
    {{-- VEHICLES PANEL --}}
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Registered Vehicles</h2>
                <p class="muted">Vehicles belonging to this resident</p>
            </div>
            <button class="btn btn-primary" type="button" id="openAddVehicle">+ Add vehicle</button>
        </div>
        @if ($resident->vehicles->isEmpty())
            <p class="empty-state">No vehicles registered.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Plate</th>
                            <th>Type</th>
                            <th>Make / Model</th>
                            <th>Color</th>
                            <th>Year</th>
                            <th>Notes</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($resident->vehicles as $vehicle)
                            <tr>
                                <td data-label="Plate"><strong>{{ $vehicle->plate_number }}</strong></td>
                                <td data-label="Type">{{ \App\Models\ResidentVehicle::TYPES[$vehicle->vehicle_type] ?? $vehicle->vehicle_type ?? '—' }}</td>
                                <td data-label="Make/Model">{{ $vehicle->make }} {{ $vehicle->model }}</td>
                                <td data-label="Color">{{ $vehicle->color ?? '—' }}</td>
                                <td data-label="Year">{{ $vehicle->year ?? '—' }}</td>
                                <td data-label="Notes">{{ $vehicle->notes ?? '—' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('residents.vehicles.destroy', [$resident, $vehicle]) }}" onsubmit="return confirm('Remove this vehicle?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-secondary" type="submit" style="padding:0.2rem 0.6rem;font-size:0.75rem;">Remove</button>
                                    </form>
                                </td>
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

                <label>
                    <span>Status</span>
                    <select name="status">
                        @foreach (\App\Models\Resident::STATUSES as $val => $label)
                            <option value="{{ $val }}" {{ old('status', $resident->status ?? 'active') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-edit>Cancel</button>
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ADD VEHICLE MODAL --}}
    <div class="modal" id="addVehicleModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="addVehicleTitle">
            <button class="modal-close" type="button" data-close-vehicle aria-label="Close">&times;</button>
            <h2 class="modal-title" id="addVehicleTitle">Register Vehicle</h2>
            <form method="POST" action="{{ route('residents.vehicles.store', $resident) }}" style="display:grid;gap:0.9rem;">
                @csrf
                <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                    <label>
                        <span>Plate number <span style="color:#b91c1c;">*</span></span>
                        <input type="text" name="plate_number" required placeholder="KCB 123A">
                    </label>
                    <label>
                        <span>Vehicle type</span>
                        <select name="vehicle_type">
                            <option value="">Select type</option>
                            @foreach (\App\Models\ResidentVehicle::TYPES as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                    <label>
                        <span>Make</span>
                        <input type="text" name="make" placeholder="Toyota">
                    </label>
                    <label>
                        <span>Model</span>
                        <input type="text" name="model" placeholder="Corolla">
                    </label>
                </div>
                <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                    <label>
                        <span>Color</span>
                        <input type="text" name="color" placeholder="Silver">
                    </label>
                    <label>
                        <span>Year</span>
                        <input type="number" name="year" min="1950" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}">
                    </label>
                </div>
                <label>
                    <span>Notes</span>
                    <textarea name="notes" rows="2" placeholder="Any additional info"></textarea>
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-vehicle>Cancel</button>
                    <button class="btn btn-primary" type="submit">Register vehicle</button>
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

        const vehicleModal = document.getElementById('addVehicleModal');
        document.getElementById('openAddVehicle')?.addEventListener('click', () => open(vehicleModal));
        vehicleModal?.querySelectorAll('[data-close-vehicle]').forEach(btn => btn.addEventListener('click', () => close(vehicleModal)));
        vehicleModal?.addEventListener('click', e => { if (e.target === vehicleModal) close(vehicleModal); });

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
