@extends('layouts.app')

@section('title', 'Edit Scheduled Service')
@section('page-breadcrumb', 'Maintenance / Scheduled Services / Edit')
@section('page-title', 'Edit Scheduled Service')
@section('page-subtitle', 'Update this scheduled maintenance service.')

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

    <form method="POST" action="{{ route('maintenance.services.update', $service) }}">
        @csrf @method('PUT')
        <div class="grid">
            <label>
                Property
                <select name="property_id" id="propertySelect">
                    <option value="">— None —</option>
                    @foreach ($properties as $property)
                        <option value="{{ $property->id }}" {{ old('property_id', $service->property_id) == $property->id ? 'selected' : '' }}>
                            {{ $property->name }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                Unit <span style="color:#64748b;font-weight:400;">(optional)</span>
                <select name="unit_id" id="unitSelect">
                    <option value="">— None —</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}" data-property="{{ $unit->property_id }}" {{ old('unit_id', $service->unit_id) == $unit->id ? 'selected' : '' }}>
                            {{ $unit->unit_number }}
                        </option>
                    @endforeach
                </select>
            </label>
        </div>
        <div style="margin-top:1rem;">
            <label>
                Service Name <span style="color:#dc2626;">*</span>
                <input type="text" name="service_name" value="{{ old('service_name', $service->service_name) }}" required maxlength="255">
            </label>
        </div>
        <div style="margin-top:1rem;">
            <label>
                Description
                <textarea name="description" maxlength="2000">{{ old('description', $service->description) }}</textarea>
            </label>
        </div>
        <div class="grid" style="margin-top:1rem;">
            <label>
                Frequency <span style="color:#dc2626;">*</span>
                <select name="frequency" required>
                    <option value="one_time"  {{ old('frequency', $service->frequency) === 'one_time'  ? 'selected' : '' }}>One Time</option>
                    <option value="weekly"    {{ old('frequency', $service->frequency) === 'weekly'    ? 'selected' : '' }}>Weekly</option>
                    <option value="monthly"   {{ old('frequency', $service->frequency) === 'monthly'   ? 'selected' : '' }}>Monthly</option>
                    <option value="quarterly" {{ old('frequency', $service->frequency) === 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                    <option value="yearly"    {{ old('frequency', $service->frequency) === 'yearly'    ? 'selected' : '' }}>Yearly</option>
                </select>
            </label>
            <label>
                Next Service Date <span style="color:#dc2626;">*</span>
                <input type="date" name="next_service_date" value="{{ old('next_service_date', $service->next_service_date->toDateString()) }}" required>
            </label>
            <label>
                Estimated Cost (KES)
                <input type="number" name="estimated_cost" value="{{ old('estimated_cost', $service->estimated_cost) }}" min="0" step="0.01">
            </label>
        </div>
        <div style="margin-top:1rem;">
            <label>
                Notes
                <textarea name="notes" maxlength="2000">{{ old('notes', $service->notes) }}</textarea>
            </label>
        </div>
        <div class="form-actions" style="margin-top:1.5rem;">
            <a href="{{ route('maintenance.services.show', $service) }}" class="btn btn-secondary">Cancel</a>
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
        allUnitOptions.forEach(opt => { opt.hidden = pid && opt.dataset.property !== pid; });
    }

    propSel.addEventListener('change', filterUnits);
    filterUnits();
})();
</script>
@endpush
@endsection
