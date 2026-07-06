@extends('layouts.app')

@section('title', 'Add Parking Slot')
@section('page-title', 'Add Parking Slot')
@section('page-subtitle', 'Register a new parking space')
@section('page-breadcrumb', 'Parking / Add')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <form method="POST" action="{{ route('parking.store') }}">
        @csrf

        <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Property <span style="color:#dc2626;">*</span></span>
                <select name="property_id" id="parkingPropertySelect" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">Select Property</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}" {{ old('property_id')==$property->id?'selected':'' }}>{{ $property->name }}</option>
                    @endforeach
                </select>
                @error('property_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Slot Number <span style="color:#dc2626;">*</span></span>
                <input type="text" name="slot_number" value="{{ old('slot_number') }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('slot_number')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Type</span>
                <select name="type" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="covered" {{ old('type')=='covered'?'selected':'' }}>Covered</option>
                    <option value="open" {{ old('type')=='open'?'selected':'' }}>Open</option>
                    <option value="disabled" {{ old('type')=='disabled'?'selected':'' }}>Disabled</option>
                </select>
                @error('type')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Monthly Fee (KES)</span>
                <input type="number" name="monthly_fee" value="{{ old('monthly_fee') }}" min="0" step="0.01" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('monthly_fee')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Assign to Resident (optional)</span>
                <select name="assigned_to_resident_id" id="parkingResidentSelect" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select property first —</option>
                    @foreach($residents as $resident)
                        <option value="{{ $resident->id }}"
                            data-property-id="{{ $residentPropertyMap[$resident->id] ?? '' }}"
                            {{ old('assigned_to_resident_id')==$resident->id?'selected':'' }}
                            hidden>
                            {{ $resident->name }}
                        </option>
                    @endforeach
                </select>
                <small class="muted">Select a property above to see residents in it.</small>
                @error('assigned_to_resident_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div style="margin-top:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Notes</span>
                <textarea name="notes" rows="3" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('notes') }}</textarea>
                @error('notes')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div class="action-row" style="display:flex;gap:0.75rem;margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn btn-primary">Save Parking Slot</button>
            <a href="{{ route('parking.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>

@endsection

@push('scripts')
<script>
    (function () {
        const propSelect      = document.getElementById('parkingPropertySelect');
        const residentSelect  = document.getElementById('parkingResidentSelect');
        if (!propSelect || !residentSelect) return;

        function filterResidents() {
            const selectedProp = propSelect.value;
            const options      = residentSelect.querySelectorAll('option[data-property-id]');
            let visibleCount   = 0;

            options.forEach(opt => {
                const match = selectedProp && opt.dataset.propertyId === selectedProp;
                opt.hidden = !match;
                if (match) visibleCount++;
            });

            // Reset placeholder
            residentSelect.options[0].textContent = visibleCount
                ? 'Unassigned'
                : (selectedProp ? 'No residents in this property' : '— Select property first —');

            // If current selection is now hidden, reset
            const current = residentSelect.selectedOptions[0];
            if (current && current.hidden) residentSelect.value = '';
        }

        propSelect.addEventListener('change', filterResidents);
        filterResidents(); // run on load in case of old() value
    })();
</script>
@endpush
