@extends('layouts.app')

@section('title', 'Site Visit Details')
@section('page-title', 'Site Visit Details')
@section('page-subtitle', 'View property viewing appointment')
@section('page-breadcrumb', 'Sales / Visits / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

@php
    $statusColors = [
        'scheduled'  => ['bg'=>'#dbeafe','color'=>'#1e40af'],
        'completed'  => ['bg'=>'#d1fae5','color'=>'#065f46'],
        'cancelled'  => ['bg'=>'#fee2e2','color'=>'#991b1b'],
    ];
    $sc = $statusColors[$visit->status] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
@endphp

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('sales.visits.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('sales.visits.edit', $visit) }}" class="btn btn-primary">Edit Visit</a>
    <form method="POST" action="{{ route('sales.visits.destroy', $visit) }}" style="display:inline;" onsubmit="return confirm('Delete this site visit?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;margin-bottom:1.5rem;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $visit->visitor_name }}</h2>
            <div style="color:#64748b;font-size:0.9rem;">{{ $visit->listing->title ?? '' }}</div>
        </div>
        <span style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:0.35rem 0.9rem;border-radius:999px;font-size:0.85rem;font-weight:600;text-transform:capitalize;">{{ $visit->status }}</span>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Listing</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visit->listing->title ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Buyer</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visit->buyer->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Phone</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visit->phone ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Email</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visit->email ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Visit Date</td>
                <td style="padding:0.85rem 0;color:#0f172a;font-weight:500;">{{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('d M Y H:i') : '—' }}</td>
            </tr>
            <tr>
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Notes</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $visit->notes ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.5rem;">
    <h3 style="font-family:'Sora',sans-serif;font-size:1rem;font-weight:600;color:#0f172a;margin:0 0 1rem;">Update Status</h3>
    <form method="POST" action="{{ route('sales.visits.update', $visit) }}" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:flex-end;">
        @csrf
        @method('PUT')
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:200px;">
            <span style="font-size:0.875rem;font-weight:500;color:#374151;">Status</span>
            <select name="status" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.6rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;color:#0f172a;">
                <option value="scheduled" {{ $visit->status=='scheduled'?'selected':'' }}>Scheduled</option>
                <option value="completed" {{ $visit->status=='completed'?'selected':'' }}>Completed</option>
                <option value="cancelled" {{ $visit->status=='cancelled'?'selected':'' }}>Cancelled</option>
            </select>
        </label>
        <input type="hidden" name="listing_id" value="{{ $visit->listing_id }}">
        <input type="hidden" name="visitor_name" value="{{ $visit->visitor_name }}">
        <input type="hidden" name="visit_date" value="{{ $visit->visit_date }}">
        <button type="submit" class="btn btn-primary">Update Status</button>
    </form>
</section>

@endsection
