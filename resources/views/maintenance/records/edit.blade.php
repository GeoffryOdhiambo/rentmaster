@extends('layouts.app')

@section('title', 'Edit Maintenance Record')
@section('page-breadcrumb', 'Maintenance / Records / Edit')
@section('page-title', 'Edit Maintenance Record')
@section('page-subtitle', 'Update the details for this maintenance activity.')

@section('content')
<section class="card" style="max-width:720px;">
    @if ($errors->any())
        <div class="alert" style="border-color:#dc2626;background:#fef2f2;color:#991b1b;">
            <ul style="margin:0;padding-left:1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('maintenance.records.update', $record) }}">
        @csrf @method('PUT')
        <div class="grid">
            <label>
                Property
                <select name="property_id" id="propertySelect">
                    <option value="">— None —</option>
                    @foreach ($properties as $property)
                        <option value="{{ $property->id }}" {{ old('property_id', $record->property_id) == $property->id ? 'selected' : '' }}>
                            {{ $property->name }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                Unit
                <select name="unit_id" id="unitSelect">
                    <option value="">— None —</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}" data-property="{{ $unit->property_id }}" {{ old('unit_id', $record->unit_id) == $unit->id ? 'selected' : '' }}>
                            {{ $unit->unit_number }}
                        </option>
                    @endforeach
                </select>
            </label>
        </div>
        <div style="margin-top:1rem;">
            <label>
                Issue / Description <span style="color:#dc2626;">*</span>
                <input type="text" name="issue" value="{{ old('issue', $record->issue) }}" required maxlength="500">
            </label>
        </div>
        <div class="grid" style="margin-top:1rem;">
            <label>
                Date <span style="color:#dc2626;">*</span>
                <input type="date" name="date" value="{{ old('date', $record->date->toDateString()) }}" required>
            </label>
            <label>
                Cost (KES)
                <input type="number" name="cost" value="{{ old('cost', $record->cost) }}" min="0" step="0.01">
            </label>
            <label>
                Status <span style="color:#dc2626;">*</span>
                <select name="status" required>
                    <option value="pending" {{ old('status', $record->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="ongoing" {{ old('status', $record->status) === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="completed" {{ old('status', $record->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </label>
        </div>
        <div style="margin-top:1rem;">
            <label>
                Notes
                <textarea name="notes" maxlength="2000">{{ old('notes', $record->notes) }}</textarea>
            </label>
        </div>
        <div class="form-actions" style="margin-top:1.5rem;">
            <a href="{{ route('maintenance.records.show', $record) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</section>

@push('scripts')
<script>
(function () {
    const propSel = document.getElementById('propertySelect');
    const unitSel = document.getElementById('unitSelect');
    const allUnitOptions = Array.from(unitSel.querySelectorAll('option[data-property]'));

    function filterUnits() {
        const pid = propSel.value;
        allUnitOptions.forEach(opt => {
            opt.hidden = pid && opt.dataset.property !== pid;
        });
    }

    propSel.addEventListener('change', filterUnits);
    filterUnits();
})();
</script>
@endpush
@endsection
