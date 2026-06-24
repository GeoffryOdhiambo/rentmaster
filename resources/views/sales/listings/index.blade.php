@extends('layouts.app')

@section('title', 'Property Listings')
@section('page-title', 'Property Listings')
@section('page-subtitle', 'Manage sales and rental listings')
@section('page-breadcrumb', 'Sales / Listings')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;margin-bottom:1.5rem;padding:1.25rem 1.5rem;">
    <form method="GET" action="{{ route('sales.listings.index') }}" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;">
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:160px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Status</span>
            <select name="status" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All Statuses</option>
                <option value="available" {{ request('status')=='available'?'selected':'' }}>Available</option>
                <option value="reserved" {{ request('status')=='reserved'?'selected':'' }}>Reserved</option>
                <option value="sold" {{ request('status')=='sold'?'selected':'' }}>Sold</option>
                <option value="rented" {{ request('status')=='rented'?'selected':'' }}>Rented</option>
            </select>
        </label>
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:160px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Listing Type</span>
            <select name="listing_type" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All Types</option>
                <option value="sale" {{ request('listing_type')=='sale'?'selected':'' }}>Sale</option>
                <option value="rent" {{ request('listing_type')=='rent'?'selected':'' }}>Rent</option>
            </select>
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('sales.listings.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</section>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:600;color:#0f172a;margin:0;">All Listings</h2>
        <a href="{{ route('sales.listings.create') }}" class="btn btn-primary" style="display:flex;align-items:center;gap:0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Listing
        </a>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Title</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Type</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Price</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Status</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Location</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Beds</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Baths</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Published</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($listings as $listing)
                @php
                    $statusColors = [
                        'available' => ['bg'=>'#d1fae5','color'=>'#065f46'],
                        'reserved'  => ['bg'=>'#fef3c7','color'=>'#92400e'],
                        'sold'      => ['bg'=>'#dbeafe','color'=>'#1e40af'],
                        'rented'    => ['bg'=>'#d1fae5','color'=>'#065f46'],
                    ];
                    $sc = $statusColors[$listing->status] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td data-label="Title" style="padding:0.9rem 1rem;color:#0f172a;font-weight:500;">{{ $listing->title }}</td>
                    <td data-label="Type" style="padding:0.9rem 1rem;color:#334155;text-transform:capitalize;">{{ ucfirst($listing->listing_type) }}</td>
                    <td data-label="Price" style="padding:0.9rem 1rem;color:#334155;font-weight:600;">KES {{ number_format($listing->price, 2) }}</td>
                    <td data-label="Status" style="padding:0.9rem 1rem;">
                        <span style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:0.25rem 0.65rem;border-radius:999px;font-size:0.78rem;font-weight:600;text-transform:capitalize;">{{ $listing->status }}</span>
                    </td>
                    <td data-label="Location" style="padding:0.9rem 1rem;color:#334155;">{{ $listing->location ?? '—' }}</td>
                    <td data-label="Beds" style="padding:0.9rem 1rem;color:#334155;">{{ $listing->bedrooms ?? '—' }}</td>
                    <td data-label="Baths" style="padding:0.9rem 1rem;color:#334155;">{{ $listing->bathrooms ?? '—' }}</td>
                    <td data-label="Published" style="padding:0.9rem 1rem;">
                        @if($listing->is_published)
                            <span style="background:#d1fae5;color:#065f46;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.75rem;font-weight:600;">Yes</span>
                        @else
                            <span style="background:#f1f5f9;color:#475569;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.75rem;font-weight:600;">No</span>
                        @endif
                    </td>
                    <td data-label="Actions" style="padding:0.9rem 1rem;">
                        <div style="display:flex;gap:0.4rem;">
                            <a href="{{ route('sales.listings.show', $listing) }}" class="icon-button" title="View" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>
                            <a href="{{ route('sales.listings.edit', $listing) }}" class="icon-button" title="Edit" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                            </a>
                            <form method="POST" action="{{ route('sales.listings.destroy', $listing) }}" style="display:inline;" onsubmit="return confirm('Delete this listing?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-button" title="Delete" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #fecaca;background:#fff;color:#dc2626;cursor:pointer;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4h6v2"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="padding:2.5rem;text-align:center;color:#64748b;">No listings found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
</section>

@endsection
