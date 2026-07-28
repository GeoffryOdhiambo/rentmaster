@extends('layouts.app')

@section('title', 'Add ' . strtolower($pageLabel ?? 'resident') . ' - RentalMaster')
@section('page-breadcrumb', ($pageLabel ?? 'Residents') . ' / Add member')
@section('page-title', 'Add ' . strtolower($pageLabel ?? 'resident'))
@section('page-subtitle', 'Capture the member details and contact info.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Become a member</h2>
                <p class="muted">Complete the form below to register a household.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('residents.index', ($personType ?? null) ? ['person_type' => $personType] : []) }}">Back to register</a>
        </div>

        <form action="{{ route('residents.store') }}" method="POST" style="display:grid;gap:1rem;margin-top:1.5rem;">
            @csrf
            @if($personType ?? null)
                <input type="hidden" name="person_type" value="{{ $personType }}">
            @endif
            <label>
                <span>Full name *</span>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <div class="grid">
                <label>
                    <span>Plot number / house</span>
                    <input type="text" name="plot_number" value="{{ old('plot_number') }}">
                    @error('plot_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Mobile number</span>
                    <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" placeholder="07...">
                    @error('mobile_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Alternative phone</span>
                    <input type="text" name="alternative_phone" value="{{ old('alternative_phone') }}" placeholder="07...">
                    @error('alternative_phone') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid">
                <label>
                    <span>Property</span>
                    <select name="property_id" data-property-select>
                        <option value="">Select property</option>
                        @foreach (($properties ?? collect()) as $property)
                            <option value="{{ $property->id }}" @selected((string) old('property_id') === (string) $property->id)>{{ $property->name }}</option>
                        @endforeach
                    </select>
                    <small class="muted">Only vacant units from the selected property are shown.</small>
                </label>
                <label>
                    <span>Vacant unit</span>
                    <select name="property_unit_id" data-unit-select>
                        <option value="">No unit selected</option>
                        @foreach (($availableUnits ?? collect()) as $unit)
                            <option
                                value="{{ $unit->id }}"
                                data-property-id="{{ $unit->property_id }}"
                                data-unit-number="{{ $unit->unit_number }}"
                                data-rent-amount="{{ $unit->rent_amount }}"
                                @selected((string) old('property_unit_id') === (string) $unit->id)
                            >
                                {{ $unit->property?->name }} - {{ $unit->unit_number }}{{ $unit->type ? ' (' . $unit->type . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('property_unit_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid">
                <label>
                    <span>Monthly rent / charge</span>
                    <input
                        type="number"
                        name="amount"
                        value="{{ old('amount') }}"
                        step="0.01"
                        min="0"
                        data-tenant-rent-input
                        placeholder="Select a unit to use its rent"
                    >
                    <small class="muted">Fills from the selected unit rent — editable for special rates.</small>
                    @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Deposit amount</span>
                    <input type="number" name="deposit_amount" value="{{ old('deposit_amount', 0) }}" step="0.01" min="0" placeholder="0.00">
                    <small class="muted">Leave 0 if no deposit is required.</small>
                    @error('deposit_amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <label>
                <span>Email address</span>
                <input type="email" name="email" value="{{ old('email') }}">
                @error('email') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <label>
                <span>ID number</span>
                <input type="text" name="id_number" value="{{ old('id_number') }}">
                @error('id_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <label>
                <span>Resident category</span>
                <select name="resident_category_id">
                    <option value="">Uncategorized</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('resident_category_id') === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <small class="muted">Need a new category? <a href="{{ route('resident-categories.index') }}">Create one</a>.</small>
                @error('resident_category_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <label>
                <span>Status</span>
                <select name="status">
                    @foreach(\App\Models\Resident::STATUSES as $val => $label)
                        <option value="{{ $val }}" {{ old('status','active')===$val?'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label>
                <span>Notes</span>
                <textarea name="notes" placeholder="Add internal notes if necessary">{{ old('notes') }}</textarea>
                @error('notes') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <div>
                <p style="font-weight:600;margin-bottom:0.5rem;">Linked charges</p>
                <div style="display:grid;gap:0.6rem;">
                    @forelse ($charges as $charge)
                        <div class="panel" style="padding:1rem;border-radius:8px;">
                            <strong>{{ $charge->name }}</strong>
                            <p class="muted" style="margin:0.2rem 0 0;">{{ $charge->frequency }} · KES {{ number_format((float) $charge->amount, 2) }}</p>
                            <p class="muted" style="margin:0.2rem 0 0;">{{ $charge->description }}</p>
                        </div>
                    @empty
                        <p class="muted">No service charges defined yet.</p>
                    @endforelse
                </div>
            </div>

            <div style="display:flex;gap:0.8rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="submit">Save resident</button>
                <a class="btn btn-secondary" href="{{ route('payments.index') }}">Log payment</a>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const propertySelect = document.querySelector('[data-property-select]');
            const unitSelect = document.querySelector('[data-unit-select]');
            const plotInput = document.querySelector('input[name="plot_number"]');
            const rentInput = document.querySelector('[data-tenant-rent-input]');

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

                syncRentFromUnit();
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
