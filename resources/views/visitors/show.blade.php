@extends('layouts.app')

@section('title', 'Visitor Details')
@section('page-title', 'Visitor Details')
@section('page-subtitle', 'View visitor check-in record')
@section('page-breadcrumb', 'Visitors / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('visitors.index') }}" class="btn btn-secondary">← Back</a>
    @if(!$visitor->check_out_at)
    <form method="POST" action="{{ route('visitors.checkout', $visitor) }}" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-primary">Check Out Now</button>
    </form>
    @endif
    <form method="POST" action="{{ route('visitors.destroy', $visitor) }}" style="display:inline;" onsubmit="return confirm('Delete this visitor record?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete Record</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $visitor->visitor_name }}</h2>
            <div style="color:#64748b;font-size:0.9rem;text-transform:capitalize;">{{ $visitor->visitor_type }} · {{ $visitor->property->name ?? '' }}</div>
        </div>
        @if(!$visitor->check_out_at)
            <span style="background:#d1fae5;color:#065f46;padding:0.35rem 0.9rem;border-radius:999px;font-size:0.85rem;font-weight:600;">Currently Inside</span>
        @else
            <span style="background:#f1f5f9;color:#475569;padding:0.35rem 0.9rem;border-radius:999px;font-size:0.85rem;font-weight:600;">Checked Out</span>
        @endif
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Phone</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visitor->phone ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">ID Number</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visitor->id_number ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Vehicle Registration</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visitor->vehicle_registration ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Host</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visitor->host->full_name ?? $visitor->host_name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Purpose</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visitor->purpose ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Badge Number</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visitor->badge_number ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Check In Time</td>
                <td style="padding:0.85rem 0;color:#0f172a;font-weight:500;">{{ $visitor->check_in_at ? \Carbon\Carbon::parse($visitor->check_in_at)->format('d M Y H:i') : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Check Out Time</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $visitor->check_out_at ? \Carbon\Carbon::parse($visitor->check_out_at)->format('d M Y H:i') : '—' }}</td>
            </tr>
            <tr>
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Notes</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $visitor->notes ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

@endsection
