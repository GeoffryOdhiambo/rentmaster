@extends('layouts.app')

@section('title', 'Add Patrol Log')
@section('page-title', 'Add Patrol Log')
@section('page-subtitle', 'Log a new security patrol')
@section('page-breadcrumb', 'Security / Patrols / Add')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <form method="POST" action="{{ route('security.patrols.store') }}">
        @csrf

        <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Property <span style="color:#dc2626;">*</span></span>
                <select name="property_id" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select Property —</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}" {{ old('property_id')==$property->id?'selected':'' }}>{{ $property->name }}</option>
                    @endforeach
                </select>
                @error('property_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Guard Name <span style="color:#dc2626;">*</span></span>
                <input type="text" name="guard_name" value="{{ old('guard_name') }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('guard_name')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Patrol Start <span style="color:#dc2626;">*</span></span>
                <input type="datetime-local" name="patrol_start" value="{{ old('patrol_start') }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('patrol_start')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Patrol End</span>
                <input type="datetime-local" name="patrol_end" value="{{ old('patrol_end') }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('patrol_end')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Route Covered</span>
                <input type="text" name="route_covered" value="{{ old('route_covered') }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('route_covered')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div style="margin-top:1.25rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Observations</span>
                <textarea name="observations" rows="4" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('observations') }}</textarea>
                @error('observations')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Notes</span>
                <textarea name="notes" rows="4" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('notes') }}</textarea>
                @error('notes')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div class="action-row" style="display:flex;gap:0.75rem;margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn btn-primary">Save Patrol Log</button>
            <a href="{{ route('security.patrols.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>

@endsection
