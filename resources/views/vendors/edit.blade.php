@extends('layouts.app')

@section('title', 'Edit ' . $vendor->name)
@section('page-title', 'Edit Vendor')
@section('page-subtitle', $vendor->name)
@section('page-breadcrumb', 'Vendors / Edit')

@section('content')
<section class="card">
    <form method="POST" action="{{ route('vendors.update', $vendor) }}" style="display:grid;gap:1rem;max-width:720px;">
        @csrf @method('PUT')

        @if($errors->any())
            <div class="alert" style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;">
                <ul style="margin:0;padding-left:1.2rem;">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
            <label>
                <span>Company / Vendor Name <span style="color:#b91c1c;">*</span></span>
                <input type="text" name="name" value="{{ old('name', $vendor->name) }}" required>
            </label>
            <label>
                <span>Type <span style="color:#b91c1c;">*</span></span>
                <select name="type" required>
                    @foreach(\App\Models\VendorContractor::TYPES as $val => $label)
                        <option value="{{ $val }}" {{ old('type',$vendor->type)==$val?'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
            <label>
                <span>Contact Person</span>
                <input type="text" name="contact_name" value="{{ old('contact_name', $vendor->contact_name) }}">
            </label>
            <label>
                <span>Phone</span>
                <input type="text" name="phone" value="{{ old('phone', $vendor->phone) }}">
            </label>
            <label>
                <span>Email</span>
                <input type="email" name="email" value="{{ old('email', $vendor->email) }}">
            </label>
        </div>

        <label>
            <span>Address</span>
            <input type="text" name="address" value="{{ old('address', $vendor->address) }}">
        </label>

        <label>
            <span>Registration / KRA Number</span>
            <input type="text" name="registration_number" value="{{ old('registration_number', $vendor->registration_number) }}">
        </label>

        <label>
            <span>Services Offered</span>
            <textarea name="services" rows="3">{{ old('services', $vendor->services) }}</textarea>
        </label>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
            <label>
                <span>Contract Start</span>
                <input type="date" name="contract_start" value="{{ old('contract_start', $vendor->contract_start?->format('Y-m-d')) }}">
            </label>
            <label>
                <span>Contract End</span>
                <input type="date" name="contract_end" value="{{ old('contract_end', $vendor->contract_end?->format('Y-m-d')) }}">
            </label>
            <label>
                <span>Contract Value (KES)</span>
                <input type="number" name="contract_value" value="{{ old('contract_value', $vendor->contract_value) }}" min="0" step="0.01">
            </label>
        </div>

        <label>
            <span>Contract Notes / Terms</span>
            <textarea name="contract_notes" rows="3">{{ old('contract_notes', $vendor->contract_notes) }}</textarea>
        </label>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
            <label>
                <span>Status <span style="color:#b91c1c;">*</span></span>
                <select name="status" required>
                    @foreach(\App\Models\VendorContractor::STATUSES as $val => $label)
                        <option value="{{ $val }}" {{ old('status',$vendor->status)==$val?'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Rating (1–5)</span>
                <input type="number" name="rating" value="{{ old('rating', $vendor->rating) }}" min="1" max="5">
            </label>
        </div>

        <label>
            <span>Performance Notes</span>
            <textarea name="performance_notes" rows="2">{{ old('performance_notes', $vendor->performance_notes) }}</textarea>
        </label>

        <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
            <button type="submit" class="btn btn-primary">Update Vendor</button>
            <a href="{{ route('vendors.show', $vendor) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>
@endsection
