@extends('layouts.app')

@section('title', 'Add property - RentalMaster')
@section('page-breadcrumb', 'Property Management / Properties / Add')
@section('page-title', 'Add property')
@section('page-subtitle', 'Capture the property name, location, and description.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">New property</h2>
                <p class="muted">Create the property first, then add units or plots under it.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('properties.index') }}">Back to properties</a>
        </div>

        <form method="POST" action="{{ route('properties.store') }}" style="display:grid;gap:1.25rem;margin-top:1rem;">
            @csrf

            {{-- Property Type selector --}}
            <div>
                <span style="display:block;font-size:0.82rem;font-weight:600;color:#374151;margin-bottom:0.6rem;">Property Type <span style="color:#dc2626;">*</span></span>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                    <label style="cursor:pointer;">
                        <input type="radio" name="property_type" value="block" {{ old('property_type','block')==='block' ? 'checked' : '' }} style="display:none;" class="property-type-radio">
                        <div class="property-type-card {{ old('property_type','block')==='block' ? 'selected' : '' }}">
                            <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.35rem;">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <strong style="font-size:0.85rem;">Rental Block / Apartment</strong>
                            </div>
                            <p style="margin:0;font-size:0.75rem;color:#64748b;line-height:1.45;">Multi-unit building with numbered apartments or rooms. Each sub-division is a <strong>Unit</strong> (e.g. Unit A1, Apt 3B).</p>
                        </div>
                    </label>
                    <label style="cursor:pointer;">
                        <input type="radio" name="property_type" value="estate" {{ old('property_type')==='estate' ? 'checked' : '' }} style="display:none;" class="property-type-radio">
                        <div class="property-type-card {{ old('property_type')==='estate' ? 'selected' : '' }}">
                            <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.35rem;">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                <strong style="font-size:0.85rem;">Gated Estate / Subdivision</strong>
                            </div>
                            <p style="margin:0;font-size:0.75rem;color:#64748b;line-height:1.45;">Community with individually owned or rented land parcels. Each sub-division is a <strong>Plot</strong> (e.g. Plot 001, Phase 1–P5).</p>
                        </div>
                    </label>
                </div>
                @error('property_type') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </div>

            <div class="grid">
                <label>
                    <span>Property name</span>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Karuguru Plaza" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Location</span>
                    <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g. Kiambu Road">
                    @error('location') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>
            <label>
                <span>Description</span>
                <textarea name="description" placeholder="Brief notes about the property">{{ old('description') }}</textarea>
                @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('properties.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save property</button>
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
    .property-type-card:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }
    .property-type-card.selected {
        border-color: #0ea5e9;
        background: #f0f9ff;
    }
    .property-type-card.selected strong {
        color: #0284c7;
    }
    .property-type-card.selected svg {
        stroke: #0284c7;
    }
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
