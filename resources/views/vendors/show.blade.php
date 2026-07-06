@extends('layouts.app')

@section('title', $vendor->name)
@section('page-title', $vendor->name)
@section('page-subtitle', \App\Models\VendorContractor::TYPES[$vendor->type] ?? $vendor->type)
@section('page-breadcrumb', 'Vendors / ' . $vendor->name)

@section('content')

@if(session('success'))
<div class="alert">{{ session('success') }}</div>
@endif

@php
    $sc = ['active'=>'background:#d1fae5;color:#065f46;','inactive'=>'background:#f1f5f9;color:#475569;','blacklisted'=>'background:#fee2e2;color:#991b1b;'];
    $ss = $sc[$vendor->status] ?? $sc['active'];
@endphp

<section class="card">
    <div class="card-header">
        <div>
            <h2 style="margin:0;">{{ $vendor->name }}</h2>
            <p class="muted">{{ $vendor->contact_name ?? '' }}{{ $vendor->phone ? ' · '.$vendor->phone : '' }}{{ $vendor->email ? ' · '.$vendor->email : '' }}</p>
        </div>
        <div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
            <span style="{{ $ss }}padding:0.25rem 0.75rem;border-radius:999px;font-size:0.75rem;font-weight:700;text-transform:uppercase;">{{ \App\Models\VendorContractor::STATUSES[$vendor->status] ?? ucfirst($vendor->status) }}</span>
            <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('vendors.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-top:1rem;">
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Type</div>
            <strong>{{ \App\Models\VendorContractor::TYPES[$vendor->type] ?? $vendor->type }}</strong>
        </div>
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Contact</div>
            <strong>{{ $vendor->contact_name ?? '—' }}</strong>
        </div>
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Phone</div>
            <strong>{{ $vendor->phone ?? '—' }}</strong>
        </div>
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Email</div>
            <strong>{{ $vendor->email ?? '—' }}</strong>
        </div>
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Reg. Number</div>
            <strong>{{ $vendor->registration_number ?? '—' }}</strong>
        </div>
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Rating</div>
            <strong>
                @if($vendor->rating)
                    @for($i=1;$i<=5;$i++)<span style="color:{{ $i<=$vendor->rating?'#f59e0b':'#d1d5db' }};">★</span>@endfor
                    ({{ $vendor->rating }}/5)
                @else
                    Not rated
                @endif
            </strong>
        </div>
    </div>
</section>

@if($vendor->services || $vendor->contract_notes || $vendor->performance_notes)
<section class="card" style="margin-top:1rem;">
    <h2 style="margin:0 0 1rem;">Details</h2>
    <div style="display:grid;gap:1rem;">
        @if($vendor->services)
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;margin-bottom:0.4rem;">Services Offered</div>
            <p style="margin:0;white-space:pre-line;">{{ $vendor->services }}</p>
        </div>
        @endif
        @if($vendor->address)
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;margin-bottom:0.4rem;">Address</div>
            <p style="margin:0;">{{ $vendor->address }}</p>
        </div>
        @endif
    </div>
</section>
@endif

@if($vendor->contract_start || $vendor->contract_end || $vendor->contract_value || $vendor->contract_notes)
<section class="card" style="margin-top:1rem;">
    <h2 style="margin:0 0 1rem;">Contract</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:1rem;">
        @if($vendor->contract_start)
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Start Date</div>
            <strong>{{ $vendor->contract_start->format('d M Y') }}</strong>
        </div>
        @endif
        @if($vendor->contract_end)
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">End Date</div>
            <strong>{{ $vendor->contract_end->format('d M Y') }}</strong>
        </div>
        @endif
        @if($vendor->contract_value)
        <div class="panel">
            <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Contract Value</div>
            <strong>KES {{ number_format($vendor->contract_value, 2) }}</strong>
        </div>
        @endif
    </div>
    @if($vendor->contract_notes)
    <div class="panel">
        <div class="muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;margin-bottom:0.4rem;">Contract Notes</div>
        <p style="margin:0;white-space:pre-line;">{{ $vendor->contract_notes }}</p>
    </div>
    @endif
</section>
@endif

@if($vendor->performance_notes)
<section class="card" style="margin-top:1rem;">
    <h2 style="margin:0 0 0.75rem;">Performance Notes</h2>
    <p style="margin:0;white-space:pre-line;">{{ $vendor->performance_notes }}</p>
</section>
@endif

<div style="margin-top:1.5rem;">
    <form method="POST" action="{{ route('vendors.destroy', $vendor) }}" onsubmit="return confirm('Permanently delete {{ $vendor->name }}?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-secondary" style="color:#ef4444;border-color:#fca5a5;">Delete Vendor</button>
    </form>
</div>
@endsection
