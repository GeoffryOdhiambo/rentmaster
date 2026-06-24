@extends('layouts.app')

@section('title', 'Edit Complaint')
@section('page-title', 'Edit Complaint')
@section('page-subtitle', 'Update complaint details')
@section('page-breadcrumb', 'Complaints / Edit')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <form method="POST" action="{{ route('complaints.update', $complaint) }}">
        @csrf
        @method('PUT')

        <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Property <span style="color:#dc2626;">*</span></span>
                <select name="property_id" id="property_id" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select Property —</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}" {{ old('property_id', $complaint->property_id)==$property->id?'selected':'' }}>{{ $property->name }}</option>
                    @endforeach
                </select>
                @error('property_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Unit</span>
                <select name="unit_id" id="unit_id" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select Unit —</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" data-property="{{ $unit->property_id }}" {{ old('unit_id', $complaint->unit_id)==$unit->id?'selected':'' }}>{{ $unit->unit_number }}</option>
                    @endforeach
                </select>
                @error('unit_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Resident <span style="color:#dc2626;">*</span></span>
                <select name="resident_id" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select Resident —</option>
                    @foreach($residents as $resident)
                        <option value="{{ $resident->id }}" {{ old('resident_id', $complaint->resident_id)==$resident->id?'selected':'' }}>{{ $resident->full_name }}</option>
                    @endforeach
                </select>
                @error('resident_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Type <span style="color:#dc2626;">*</span></span>
                <select name="type" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select Type —</option>
                    @foreach(\App\Models\Complaint::TYPES ?? ['noise','maintenance','neighbor','security','other'] as $type)
                        <option value="{{ $type }}" {{ old('type', $complaint->type)==$type?'selected':'' }}>{{ ucwords(str_replace('_',' ',$type)) }}</option>
                    @endforeach
                </select>
                @error('type')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Priority</span>
                <select name="priority" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="normal" {{ old('priority', $complaint->priority)=='normal'?'selected':'' }}>Normal</option>
                    <option value="low" {{ old('priority', $complaint->priority)=='low'?'selected':'' }}>Low</option>
                    <option value="high" {{ old('priority', $complaint->priority)=='high'?'selected':'' }}>High</option>
                    <option value="urgent" {{ old('priority', $complaint->priority)=='urgent'?'selected':'' }}>Urgent</option>
                </select>
                @error('priority')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Status</span>
                <select name="status" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="open" {{ old('status', $complaint->status)=='open'?'selected':'' }}>Open</option>
                    <option value="in_progress" {{ old('status', $complaint->status)=='in_progress'?'selected':'' }}>In Progress</option>
                    <option value="resolved" {{ old('status', $complaint->status)=='resolved'?'selected':'' }}>Resolved</option>
                </select>
                @error('status')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Assigned To</span>
                <select name="assigned_to" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Unassigned —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assigned_to', $complaint->assigned_to)==$user->id?'selected':'' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('assigned_to')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div style="margin-top:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Subject <span style="color:#dc2626;">*</span></span>
                <input type="text" name="subject" value="{{ old('subject', $complaint->subject) }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('subject')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div style="margin-top:1.25rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Description <span style="color:#dc2626;">*</span></span>
                <textarea name="description" rows="5" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('description', $complaint->description) }}</textarea>
                @error('description')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Resolution Notes</span>
                <textarea name="resolution_notes" rows="5" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('resolution_notes', $complaint->resolution_notes) }}</textarea>
                @error('resolution_notes')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div class="action-row" style="display:flex;gap:0.75rem;margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn btn-primary">Update Complaint</button>
            <a href="{{ route('complaints.show', $complaint) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>

<script>
document.getElementById('property_id').addEventListener('change', function () {
    var propertyId = this.value;
    var unitSelect = document.getElementById('unit_id');
    var options = unitSelect.querySelectorAll('option[data-property]');
    options.forEach(function (opt) {
        opt.style.display = (!propertyId || opt.dataset.property == propertyId) ? '' : 'none';
    });
    unitSelect.value = '';
});
</script>

@endsection
