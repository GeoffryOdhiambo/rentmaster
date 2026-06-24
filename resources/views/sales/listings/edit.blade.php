@extends('layouts.app')

@section('title', 'Edit Listing')
@section('page-title', 'Edit Listing')
@section('page-subtitle', 'Update property listing details')
@section('page-breadcrumb', 'Sales / Listings / Edit')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <form method="POST" action="{{ route('sales.listings.update', $listing) }}">
        @csrf
        @method('PUT')

        <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Property</span>
                <select name="property_id" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select Property (optional) —</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}" {{ old('property_id', $listing->property_id)==$property->id?'selected':'' }}>{{ $property->name }}</option>
                    @endforeach
                </select>
                @error('property_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Title <span style="color:#dc2626;">*</span></span>
                <input type="text" name="title" value="{{ old('title', $listing->title) }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('title')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Listing Type <span style="color:#dc2626;">*</span></span>
                <select name="listing_type" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="sale" {{ old('listing_type', $listing->listing_type)=='sale'?'selected':'' }}>For Sale</option>
                    <option value="rent" {{ old('listing_type', $listing->listing_type)=='rent'?'selected':'' }}>For Rent</option>
                </select>
                @error('listing_type')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Price (KES) <span style="color:#dc2626;">*</span></span>
                <input type="number" name="price" value="{{ old('price', $listing->price) }}" min="0" step="0.01" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('price')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Status</span>
                <select name="status" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="available" {{ old('status', $listing->status)=='available'?'selected':'' }}>Available</option>
                    <option value="reserved" {{ old('status', $listing->status)=='reserved'?'selected':'' }}>Reserved</option>
                    <option value="sold" {{ old('status', $listing->status)=='sold'?'selected':'' }}>Sold</option>
                    <option value="rented" {{ old('status', $listing->status)=='rented'?'selected':'' }}>Rented</option>
                </select>
                @error('status')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Bedrooms</span>
                <input type="number" name="bedrooms" value="{{ old('bedrooms', $listing->bedrooms) }}" min="0" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('bedrooms')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Bathrooms</span>
                <input type="number" name="bathrooms" value="{{ old('bathrooms', $listing->bathrooms) }}" min="0" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('bathrooms')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Size (sqm)</span>
                <input type="number" name="size_sqm" value="{{ old('size_sqm', $listing->size_sqm) }}" min="0" step="0.01" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('size_sqm')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Location</span>
                <input type="text" name="location" value="{{ old('location', $listing->location) }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('location')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Address</span>
                <input type="text" name="address" value="{{ old('address', $listing->address) }}" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('address')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:row;align-items:center;gap:0.6rem;padding-top:1.5rem;">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $listing->is_published) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:#0ea5e9;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Published</span>
            </label>
        </div>

        <div style="margin-top:1.25rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Description</span>
                <textarea name="description" rows="4" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('description', $listing->description) }}</textarea>
                @error('description')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Features</span>
                <textarea name="features" rows="4" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('features', $listing->features) }}</textarea>
                @error('features')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div class="action-row" style="display:flex;gap:0.75rem;margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn btn-primary">Update Listing</button>
            <a href="{{ route('sales.listings.show', $listing) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>

@endsection
