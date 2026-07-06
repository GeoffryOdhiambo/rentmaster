@extends('layouts.app')

@section('title', 'Add Vendor / Contractor')
@section('page-title', 'Add Vendor / Contractor')
@section('page-subtitle', 'Register a new service provider, contractor, or supplier')
@section('page-breadcrumb', 'Vendors / Add')

@section('content')
<section class="card">
    <form method="POST" action="{{ route('vendors.store') }}" style="display:grid;gap:1rem;max-width:720px;">
        @csrf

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
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>
                <span>Type <span style="color:#b91c1c;">*</span></span>
                <select name="type" required>
                    @foreach(\App\Models\VendorContractor::TYPES as $val => $label)
                        <option value="{{ $val }}" {{ old('type')==$val?'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
            <label>
                <span>Contact Person</span>
                <input type="text" name="contact_name" value="{{ old('contact_name') }}" placeholder="John Doe">
            </label>
            <label>
                <span>Phone</span>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+254 700 000000">
            </label>
            <label>
                <span>Email</span>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="info@vendor.co.ke">
            </label>
        </div>

        <label>
            <span>Address</span>
            <input type="text" name="address" value="{{ old('address') }}" placeholder="Physical address">
        </label>

        <label>
            <span>Registration / KRA Number</span>
            <input type="text" name="registration_number" value="{{ old('registration_number') }}" placeholder="BN/2024/...">
        </label>

        <label>
            <span>Services Offered</span>
            <textarea name="services" rows="3" placeholder="Describe what this vendor provides...">{{ old('services') }}</textarea>
        </label>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
            <label>
                <span>Contract Start</span>
                <input type="date" name="contract_start" value="{{ old('contract_start') }}">
            </label>
            <label>
                <span>Contract End</span>
                <input type="date" name="contract_end" value="{{ old('contract_end') }}">
            </label>
            <label>
                <span>Contract Value (KES)</span>
                <input type="number" name="contract_value" value="{{ old('contract_value') }}" min="0" step="0.01">
            </label>
        </div>

        <label>
            <span>Contract Notes / Terms</span>
            <textarea name="contract_notes" rows="3" placeholder="Contract terms, scope of work, payment terms...">{{ old('contract_notes') }}</textarea>
        </label>

        <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
            <label>
                <span>Status <span style="color:#b91c1c;">*</span></span>
                <select name="status" required>
                    @foreach(\App\Models\VendorContractor::STATUSES as $val => $label)
                        <option value="{{ $val }}" {{ old('status','active')==$val?'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Rating (1–5)</span>
                <input type="number" name="rating" value="{{ old('rating') }}" min="1" max="5" placeholder="5">
            </label>
        </div>

        <label>
            <span>Performance Notes</span>
            <textarea name="performance_notes" rows="2" placeholder="Notes on reliability, quality, etc.">{{ old('performance_notes') }}</textarea>
        </label>

        <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
            <button type="submit" class="btn btn-primary">Save Vendor</button>
            <a href="{{ route('vendors.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>
@endsection
