@extends('layouts.app')

@section('title', 'Edit unit - RentalMaster')
@section('page-breadcrumb', 'Property Management / Units / Edit')
@section('page-title', 'Edit unit')
@section('page-subtitle', 'Update unit assignment, rent details, and occupancy status.')

@section('content')
    @php
        $isEstate = $unit->property?->isEstate() ?? false;
        $unitLabel = $unit->property?->unitLabel() ?? 'Unit';
        $numberLabel = $unit->property?->unitNumberLabel() ?? 'Unit Number';
    @endphp

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">{{ $unitLabel }} {{ $unit->unit_number }}</h2>
                <p class="muted">{{ $unit->property?->name ?? 'No property assigned' }}</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('units.index') }}">Back to units</a>
        </div>

        <form method="POST" action="{{ route('units.update', $unit) }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf
            @method('PUT')
            <div class="grid">
                <label>
                    <span>Property</span>
                    <select name="property_id" id="unit-property-select" required>
                        @foreach ($properties as $property)
                            <option
                                value="{{ $property->id }}"
                                data-type="{{ $property->property_type }}"
                                @selected((string) old('property_id', $unit->property_id) === (string) $property->id)
                            >{{ $property->name }} ({{ $property->isEstate() ? 'Estate' : 'Block' }})</option>
                        @endforeach
                    </select>
                    @error('property_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span id="unit-number-label">{{ $numberLabel }}</span>
                    <input type="text" name="unit_number" id="unit-number-input"
                           value="{{ old('unit_number', $unit->unit_number) }}" required>
                    @error('unit_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span id="unit-type-label">{{ $isEstate ? 'Plot Type / Description' : 'Type' }}</span>
                    <input type="text" name="type" value="{{ old('type', $unit->type) }}"
                           placeholder="{{ $isEstate ? 'e.g. Corner plot, Residential' : 'e.g. 2 Bedroom' }}">
                    @error('type') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span id="unit-rent-label">{{ $isEstate ? 'Monthly Service Charge (KES)' : 'Rent Amount (KES)' }}</span>
                    <input type="number" name="rent_amount"
                           value="{{ old('rent_amount', $unit->rent_amount) }}" min="0" step="0.01">
                    @error('rent_amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span>Occupancy status</span>
                    <select name="occupancy_status" required>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('occupancy_status', $unit->occupancy_status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('occupancy_status') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('units.index') }}">Cancel</a>
                <button class="btn btn-primary" id="unit-submit-btn" type="submit">Save changes</button>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
<script>
const propertySelect = document.getElementById('unit-property-select');
const numberLabel    = document.getElementById('unit-number-label');
const typeLabel      = document.getElementById('unit-type-label');
const rentLabel      = document.getElementById('unit-rent-label');

function updateLabels() {
    const selected = propertySelect.options[propertySelect.selectedIndex];
    const isEstate = selected?.dataset?.type === 'estate';
    numberLabel.textContent = isEstate ? 'Plot Number' : 'Unit Number';
    typeLabel.textContent   = isEstate ? 'Plot Type / Description' : 'Type';
    rentLabel.textContent   = isEstate ? 'Monthly Service Charge (KES)' : 'Rent Amount (KES)';
}

propertySelect?.addEventListener('change', updateLabels);
</script>
@endpush
