@extends('layouts.app')

@section('title', 'Upload Document')
@section('page-title', 'Upload Document')
@section('page-subtitle', 'Add a new document to the system')
@section('page-breadcrumb', 'Documents / Upload')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Document Type <span style="color:#dc2626;">*</span></span>
                <select name="document_type" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— Select Type —</option>
                    @foreach(['lease','invoice','receipt','contract','notice','certificate','other'] as $type)
                        <option value="{{ $type }}" {{ old('document_type')==$type?'selected':'' }}>{{ ucwords($type) }}</option>
                    @endforeach
                </select>
                @error('document_type')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Title <span style="color:#dc2626;">*</span></span>
                <input type="text" name="title" value="{{ old('title') }}" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;color:#0f172a;">
                @error('title')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Property (optional)</span>
                <select name="property_id" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— None —</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}" {{ old('property_id')==$property->id?'selected':'' }}>{{ $property->name }}</option>
                    @endforeach
                </select>
                @error('property_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Unit (optional)</span>
                <select name="unit_id" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— None —</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ old('unit_id')==$unit->id?'selected':'' }}>{{ $unit->unit_number }} — {{ $unit->property->name ?? '' }}</option>
                    @endforeach
                </select>
                @error('unit_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Resident (optional)</span>
                <select name="resident_id" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                    <option value="">— None —</option>
                    @foreach($residents as $resident)
                        <option value="{{ $resident->id }}" {{ old('resident_id')==$resident->id?'selected':'' }}>{{ $resident->full_name }}</option>
                    @endforeach
                </select>
                @error('resident_id')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>

            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">File <span style="color:#dc2626;">*</span> <span style="font-weight:400;color:#64748b;">(max 10MB)</span></span>
                <input type="file" name="file" required style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.9rem;outline:none;background:#fff;color:#0f172a;">
                @error('file')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div style="margin-top:1.25rem;">
            <label style="display:flex;flex-direction:column;gap:0.3rem;">
                <span style="font-size:0.875rem;font-weight:500;color:#374151;">Description</span>
                <textarea name="description" rows="3" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;outline:none;resize:vertical;color:#0f172a;">{{ old('description') }}</textarea>
                @error('description')<span style="color:#dc2626;font-size:0.8rem;">{{ $message }}</span>@enderror
            </label>
        </div>

        <div class="action-row" style="display:flex;gap:0.75rem;margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #f1f5f9;">
            <button type="submit" class="btn btn-primary">Upload Document</button>
            <a href="{{ route('documents.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>

@endsection
