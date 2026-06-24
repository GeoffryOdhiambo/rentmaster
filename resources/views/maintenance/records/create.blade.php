@extends('layouts.app')

@section('title', 'Add Maintenance Record')
@section('page-breadcrumb', 'Maintenance / Records / Add')
@section('page-title', 'Add Maintenance Record')
@section('page-subtitle', 'Log a new maintenance activity.')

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

    <form method="POST" action="{{ route('maintenance.records.store') }}">
        @csrf
        <div class="grid">
            <label>
                Property
                <select name="property_id" id="propertySelect">
                    <option value="">— None —</option>
                    @foreach ($properties as $property)
                        <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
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
                        <option value="{{ $unit->id }}" data-property="{{ $unit->property_id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                            {{ $unit->unit_number }}
                        </option>
                    @endforeach
                </select>
            </label>
        </div>
        <div style="margin-top:1rem;">
            <label>
                Issue / Description <span style="color:#dc2626;">*</span>
                <input type="text" name="issue" value="{{ old('issue') }}" required maxlength="500" placeholder="e.g. Roof leak repair">
            </label>
        </div>
        <div class="grid" style="margin-top:1rem;">
            <label>
                Date <span style="color:#dc2626;">*</span>
                <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required>
            </label>
            <label>
                Cost (KES)
                <input type="number" name="cost" value="{{ old('cost') }}" min="0" step="0.01" placeholder="0.00">
            </label>
            <label>
                Status <span style="color:#dc2626;">*</span>
                <select name="status" required>
                    <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="ongoing" {{ old('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </label>
        </div>
        <div style="margin-top:1rem;">
            <label>
                Notes
                <textarea name="notes" maxlength="2000" placeholder="Additional details…">{{ old('notes') }}</textarea>
            </label>
        </div>
        <div class="form-actions" style="margin-top:1.5rem;">
            <a href="{{ route('maintenance.records.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Record</button>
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
        if (pid && unitSel.value && unitSel.options[unitSel.selectedIndex]?.dataset.property !== pid) {
            unitSel.value = '';
        }
    }

    propSel.addEventListener('change', filterUnits);
    filterUnits();
})();
</script>
@endpush
@endsection
