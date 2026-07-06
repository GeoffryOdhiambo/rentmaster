@extends('layouts.app')

@section('title', 'Vendors & Contractors')
@section('page-title', 'Vendors & Contractors')
@section('page-subtitle', 'Manage service providers, contractors, and suppliers')
@section('page-breadcrumb', 'Vendors')

@section('content')

@if(session('success'))
<div class="alert">{{ session('success') }}</div>
@endif

<section class="card" style="margin-bottom:1.5rem;padding:1.25rem 1.5rem;">
    <form method="GET" action="{{ route('vendors.index') }}" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;">
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:200px;flex:1;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Search</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, contact, phone..." style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;">
        </label>
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:150px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Type</span>
            <select name="type" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;">
                <option value="">All Types</option>
                @foreach(\App\Models\VendorContractor::TYPES as $val => $label)
                    <option value="{{ $val }}" {{ request('type')==$val?'selected':'' }}>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:150px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Status</span>
            <select name="status" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;">
                <option value="">All Statuses</option>
                @foreach(\App\Models\VendorContractor::STATUSES as $val => $label)
                    <option value="{{ $val }}" {{ request('status')==$val?'selected':'' }}>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('vendors.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</section>

<section class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-size:1.1rem;font-weight:600;color:#0f172a;margin:0;">
            All Vendors &amp; Contractors
            <span style="font-size:0.85rem;color:#64748b;font-weight:400;margin-left:0.5rem;">{{ $vendors->total() }} records</span>
        </h2>
        <a href="{{ route('vendors.create') }}" class="btn btn-primary">+ Add Vendor</a>
    </div>

    @if($vendors->isEmpty())
        <p class="empty-state">No vendors or contractors found.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Contact</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vendors as $vendor)
                        @php
                            $sc = ['active'=>'background:#d1fae5;color:#065f46;','inactive'=>'background:#f1f5f9;color:#475569;','blacklisted'=>'background:#fee2e2;color:#991b1b;'];
                            $ss = $sc[$vendor->status] ?? $sc['active'];
                        @endphp
                        <tr>
                            <td data-label="Name">
                                <a href="{{ route('vendors.show', $vendor) }}" style="text-decoration:none;font-weight:600;color:#0f172a;">{{ $vendor->name }}</a>
                                @if($vendor->registration_number)<div style="font-size:0.75rem;color:#94a3b8;">{{ $vendor->registration_number }}</div>@endif
                            </td>
                            <td data-label="Type"><span style="background:#ede9fe;color:#4c1d95;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.72rem;font-weight:600;">{{ \App\Models\VendorContractor::TYPES[$vendor->type] ?? $vendor->type }}</span></td>
                            <td data-label="Contact">{{ $vendor->contact_name ?? '—' }}</td>
                            <td data-label="Phone">{{ $vendor->phone ?? '—' }}</td>
                            <td data-label="Status"><span style="{{ $ss }}padding:0.2rem 0.6rem;border-radius:999px;font-size:0.72rem;font-weight:600;">{{ \App\Models\VendorContractor::STATUSES[$vendor->status] ?? ucfirst($vendor->status) }}</span></td>
                            <td data-label="Rating">
                                @if($vendor->rating)
                                    @for($i=1;$i<=5;$i++)
                                        <span style="color:{{ $i<=$vendor->rating?'#f59e0b':'#e2e8f0' }};">★</span>
                                    @endfor
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                            <td data-label="Actions">
                                <div class="row-actions">
                                    <a class="icon-button" href="{{ route('vendors.show', $vendor) }}" title="View">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </a>
                                    <a class="icon-button" href="{{ route('vendors.edit', $vendor) }}" title="Edit">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </a>
                                    <form method="POST" action="{{ route('vendors.destroy', $vendor) }}" onsubmit="return confirm('Delete this vendor?')">
                                        @csrf @method('DELETE')
                                        <button class="icon-button" type="submit" title="Delete" style="background:none;border:none;cursor:pointer;padding:0.35rem;">
                                            <svg viewBox="0 0 24 24" aria-hidden="true" style="stroke:#ef4444;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6M14 11v6"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="padding:1rem 1.5rem;">
            {{ $vendors->links() }}
        </div>
    @endif
</section>
@endsection
