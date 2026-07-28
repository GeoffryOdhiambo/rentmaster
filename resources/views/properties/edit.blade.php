@extends('layouts.app')

@section('title', 'Edit property - RentalMaster')
@section('page-breadcrumb', 'Property Management / Properties / Edit')
@section('page-title', 'Edit property')
@section('page-subtitle', 'Update property details and keep unit records organized.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">{{ $property->name }}</h2>
                <p class="muted">Edit the property name, type, location, and description.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('properties.index') }}">Back to properties</a>
        </div>

        <form method="POST" action="{{ route('properties.update', $property) }}" style="display:grid;gap:1.25rem;margin-top:1rem;">
            @csrf
            @method('PUT')

            {{-- Property Type selector --}}
            @php $currentType = old('property_type', $property->property_type ?? 'block'); @endphp
            <div>
                <span style="display:block;font-size:0.82rem;font-weight:600;color:#374151;margin-bottom:0.6rem;">Property Type <span style="color:#dc2626;">*</span></span>
                @if($property->units()->count() > 0)
                    <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:6px;padding:0.6rem 0.9rem;font-size:0.78rem;color:#92400e;margin-bottom:0.6rem;">
                        This property already has {{ $property->units()->count() }} {{ $property->unitLabel() }}(s). Changing the type will only affect labels — existing records are not modified.
                    </div>
                @endif
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                    <label style="cursor:pointer;">
                        <input type="radio" name="property_type" value="block" {{ $currentType === 'block' ? 'checked' : '' }} style="display:none;" class="property-type-radio">
                        <div class="property-type-card {{ $currentType === 'block' ? 'selected' : '' }}">
                            <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.35rem;">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <strong style="font-size:0.85rem;">Rental Block / Apartment</strong>
                            </div>
                            <p style="margin:0;font-size:0.75rem;color:#64748b;line-height:1.45;">Sub-divisions are <strong>Units</strong> (e.g. Unit A1, Apt 3B).</p>
                        </div>
                    </label>
                    <label style="cursor:pointer;">
                        <input type="radio" name="property_type" value="estate" {{ $currentType === 'estate' ? 'checked' : '' }} style="display:none;" class="property-type-radio">
                        <div class="property-type-card {{ $currentType === 'estate' ? 'selected' : '' }}">
                            <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.35rem;">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                <strong style="font-size:0.85rem;">Gated Estate / Subdivision</strong>
                            </div>
                            <p style="margin:0;font-size:0.75rem;color:#64748b;line-height:1.45;">Sub-divisions are <strong>Plots</strong> (e.g. Plot 001, Phase 1–P5).</p>
                        </div>
                    </label>
                </div>
                @error('property_type') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </div>

            <div class="grid">
                <label>
                    <span>Property name</span>
                    <input type="text" name="name" value="{{ old('name', $property->name) }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Location</span>
                    <input type="text" name="location" value="{{ old('location', $property->location) }}">
                    @error('location') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>
            <label>
                <span>Description</span>
                <textarea name="description">{{ old('description', $property->description) }}</textarea>
                @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('properties.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save changes</button>
            </div>
        </form>
    </section>
@endsection

@push('styles')
<style>
    .property-type-card {
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        padding: 1rem;
        transition: border-color 0.15s, background 0.15s;
        background: #fff;
    }
    .property-type-card:hover { border-color: #94a3b8; background: #f8fafc; }
    .property-type-card.selected { border-color: #0ea5e9; background: #f0f9ff; }
    .property-type-card.selected strong { color: #0284c7; }
    .property-type-card.selected svg { stroke: #0284c7; }
</style>
@endpush

@push('scripts')
<script>
    document.querySelectorAll('.property-type-radio').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.property-type-card').forEach(c => c.classList.remove('selected'));
            radio.closest('label').querySelector('.property-type-card').classList.add('selected');
        });
    });
</script>
@endpush
