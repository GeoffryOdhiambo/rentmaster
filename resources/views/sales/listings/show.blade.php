@extends('layouts.app')

@section('title', 'Listing Details')
@section('page-title', 'Listing Details')
@section('page-subtitle', 'View property listing information')
@section('page-breadcrumb', 'Sales / Listings / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

@php
    $statusColors = [
        'available' => ['bg'=>'#d1fae5','color'=>'#065f46'],
        'reserved'  => ['bg'=>'#fef3c7','color'=>'#92400e'],
        'sold'      => ['bg'=>'#dbeafe','color'=>'#1e40af'],
        'rented'    => ['bg'=>'#d1fae5','color'=>'#065f46'],
    ];
    $sc = $statusColors[$listing->status] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
@endphp

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('sales.listings.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('sales.listings.edit', $listing) }}" class="btn btn-primary">Edit Listing</a>
    <form method="POST" action="{{ route('sales.listings.destroy', $listing) }}" style="display:inline;" onsubmit="return confirm('Delete this listing?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;margin-bottom:1.5rem;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $listing->title }}</h2>
            <div style="color:#64748b;font-size:0.9rem;">{{ ucfirst($listing->listing_type) }} · {{ $listing->location ?? '' }}</div>
        </div>
        <div style="display:flex;gap:0.65rem;flex-wrap:wrap;align-items:center;">
            <span style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:700;color:#0ea5e9;">KES {{ number_format($listing->price, 2) }}</span>
            <span style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:0.3rem 0.85rem;border-radius:999px;font-size:0.82rem;font-weight:600;text-transform:capitalize;">{{ $listing->status }}</span>
        </div>
    </div>

    <table style="width:100%;border-collapse:collapse;margin-bottom:1rem;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Property</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $listing->property->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Bedrooms</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $listing->bedrooms ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Bathrooms</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $listing->bathrooms ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Size</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $listing->size_sqm ? $listing->size_sqm.' sqm' : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Address</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $listing->address ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Published</td>
                <td style="padding:0.85rem 0;">
                    @if($listing->is_published)
                        <span style="background:#d1fae5;color:#065f46;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.78rem;font-weight:600;">Yes</span>
                    @else
                        <span style="background:#f1f5f9;color:#475569;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.78rem;font-weight:600;">No</span>
                    @endif
                </td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Description</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $listing->description ?? '—' }}</td>
            </tr>
            <tr>
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Features</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $listing->features ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

@if(isset($listing->siteVisits) && $listing->siteVisits->count() > 0)
<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.5rem;margin-bottom:1.5rem;">
    <h3 style="font-family:'Sora',sans-serif;font-size:1rem;font-weight:600;color:#0f172a;margin:0 0 1rem;">Site Visits ({{ $listing->siteVisits->count() }})</h3>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8fafc;">
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Visitor</th>
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Date</th>
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($listing->siteVisits as $visit)
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:0.7rem 0.75rem;color:#334155;">{{ $visit->visitor_name }}</td>
                <td style="padding:0.7rem 0.75rem;color:#334155;font-size:0.88rem;">{{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('d M Y H:i') : '—' }}</td>
                <td style="padding:0.7rem 0.75rem;color:#334155;text-transform:capitalize;">{{ $visit->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endif

@if(isset($listing->salesAgreements) && $listing->salesAgreements->count() > 0)
<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.5rem;">
    <h3 style="font-family:'Sora',sans-serif;font-size:1rem;font-weight:600;color:#0f172a;margin:0 0 1rem;">Sales Agreements ({{ $listing->salesAgreements->count() }})</h3>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8fafc;">
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Buyer</th>
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Amount</th>
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Date</th>
                <th style="padding:0.6rem 0.75rem;text-align:left;font-size:0.78rem;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($listing->salesAgreements as $agreement)
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:0.7rem 0.75rem;color:#334155;">{{ $agreement->buyer->name ?? '—' }}</td>
                <td style="padding:0.7rem 0.75rem;color:#334155;">KES {{ number_format($agreement->amount ?? 0, 2) }}</td>
                <td style="padding:0.7rem 0.75rem;color:#334155;font-size:0.88rem;">{{ $agreement->created_at ? $agreement->created_at->format('d M Y') : '—' }}</td>
                <td style="padding:0.7rem 0.75rem;color:#334155;text-transform:capitalize;">{{ $agreement->status ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endif

@endsection
