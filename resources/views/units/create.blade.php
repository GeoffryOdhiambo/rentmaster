@extends('layouts.app')

@section('title', 'Add unit - RentalMaster')
@section('page-breadcrumb', 'Property Management / Units / Add')
@section('page-title', 'Add unit')
@section('page-subtitle', 'Assign a unit or plot to a property and set its rent and occupancy.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">New unit / plot</h2>
                <p class="muted">The label (Unit or Plot) is determined by the property type.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('units.index') }}">Back to units</a>
        </div>

        @if ($properties->isEmpty())
            <p class="empty-state">Add a property before creating units.</p>
            <div class="form-actions">
                <a class="btn btn-primary" href="{{ route('properties.create') }}">Add property</a>
            </div>
        @else
            @php
                $preselectedId = old('property_id', request('property_id'));
                $preselected   = $properties->firstWhere('id', $preselectedId);
                $isEstate      = $preselected?->isEstate() ?? false;
            @endphp
            <form method="POST" action="{{ route('units.store') }}" style="display:grid;gap:1rem;margin-top:1rem;">
                @csrf
                <div class="grid">
                    <label>
                        <span>Property</span>
                        <select name="property_id" id="unit-property-select" required>
                            <option value="">Select property</option>
                            @foreach ($properties as $property)
                                <option
                                    value="{{ $property->id }}"
                                    data-type="{{ $property->property_type }}"
                                    @selected((string) $preselectedId === (string) $property->id)
                                >{{ $property->name }} <span style="color:#94a3b8;">({{ $property->isEstate() ? 'Estate' : 'Block' }})</span></option>
                            @endforeach
                        </select>
                        @error('property_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        <span id="unit-number-label">{{ $isEstate ? 'Plot Number' : 'Unit Number' }}</span>
                        <input type="text" name="unit_number" id="unit-number-input"
                               value="{{ old('unit_number') }}"
                               placeholder="{{ $isEstate ? 'e.g. Plot 001' : 'e.g. A-101' }}" required>
                        @error('unit_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        <span id="unit-type-label">{{ $isEstate ? 'Plot Type / Description' : 'Type' }}</span>
                        <input type="text" name="type" value="{{ old('type') }}"
                               placeholder="{{ $isEstate ? 'e.g. Corner plot, Residential' : 'e.g. 2 Bedroom' }}">
                        @error('type') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        <span id="unit-rent-label">{{ $isEstate ? 'Monthly Service Charge (KES)' : 'Rent Amount (KES)' }}</span>
                        <input type="number" name="rent_amount" value="{{ old('rent_amount', 0) }}" min="0" step="0.01">
                        @error('rent_amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        <span>Occupancy status</span>
                        <select name="occupancy_status" required>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(old('occupancy_status', 'vacant') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('occupancy_status') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>

                {{-- Type badge shown below property selection --}}
                <div id="unit-type-badge" style="display:{{ $preselectedId ? 'flex' : 'none' }};align-items:center;gap:0.5rem;padding:0.5rem 0.75rem;background:#f1f5f9;border-radius:6px;font-size:0.78rem;color:#475569;">
                    <svg id="unit-type-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></svg>
                    <span id="unit-type-badge-text"></span>
                </div>

                <div class="form-actions">
                    <a class="btn btn-secondary" href="{{ route('units.index') }}">Cancel</a>
                    <button class="btn btn-primary" id="unit-submit-btn" type="submit">Save {{ $isEstate ? 'plot' : 'unit' }}</button>
                </div>
            </form>
        @endif
    </section>
@endsection

@push('scripts')
<script>
const propertySelect = document.getElementById('unit-property-select');
const numberLabel    = document.getElementById('unit-number-label');
const numberInput    = document.getElementById('unit-number-input');
const typeLabel      = document.getElementById('unit-type-label');
const rentLabel      = document.getElementById('unit-rent-label');
const submitBtn      = document.getElementById('unit-submit-btn');
const badge          = document.getElementById('unit-type-badge');
const badgeText      = document.getElementById('unit-type-badge-text');
const badgeIcon      = document.getElementById('unit-type-icon');

const BLOCK_ICON  = '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>';
const ESTATE_ICON = '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>';

function updateLabels() {
    const selected = propertySelect.options[propertySelect.selectedIndex];
    const type     = selected?.dataset?.type;

    if (!type) {
        badge.style.display = 'none';
        return;
    }

    const isEstate = type === 'estate';
    numberLabel.textContent = isEstate ? 'Plot Number' : 'Unit Number';
    numberInput.placeholder = isEstate ? 'e.g. Plot 001' : 'e.g. A-101';
    typeLabel.textContent   = isEstate ? 'Plot Type / Description' : 'Type';
    rentLabel.textContent   = isEstate ? 'Monthly Service Charge (KES)' : 'Rent Amount (KES)';
    submitBtn.textContent   = isEstate ? 'Save plot' : 'Save unit';

    badge.style.display     = 'flex';
    badgeIcon.innerHTML     = isEstate ? ESTATE_ICON : BLOCK_ICON;
    badgeText.textContent   = isEstate
        ? 'Gated Estate / Subdivision — sub-divisions are called Plots'
        : 'Rental Block / Apartment — sub-divisions are called Units';
}

propertySelect?.addEventListener('change', updateLabels);
updateLabels();
</script>
@endpush
