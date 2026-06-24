@extends('layouts.app')

@section('title', 'Patrol Details')
@section('page-title', 'Patrol Details')
@section('page-subtitle', 'View patrol log information')
@section('page-breadcrumb', 'Security / Patrols / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

@php
    $duration = null;
    if ($patrol->patrol_start && $patrol->patrol_end) {
        $duration = \Carbon\Carbon::parse($patrol->patrol_start)->diffInMinutes(\Carbon\Carbon::parse($patrol->patrol_end));
    }
@endphp

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('security.patrols.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('security.patrols.edit', $patrol) }}" class="btn btn-primary">Edit Patrol</a>
    <form method="POST" action="{{ route('security.patrols.destroy', $patrol) }}" style="display:inline;" onsubmit="return confirm('Delete this patrol log?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <div style="margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $patrol->guard_name }}</h2>
        <div style="color:#64748b;font-size:0.9rem;">{{ $patrol->property->name ?? '' }}@if($duration) · {{ $duration }} minutes@endif</div>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Property</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $patrol->property->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Patrol Start</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $patrol->patrol_start ? \Carbon\Carbon::parse($patrol->patrol_start)->format('d M Y H:i') : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Patrol End</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $patrol->patrol_end ? \Carbon\Carbon::parse($patrol->patrol_end)->format('d M Y H:i') : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Duration</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $duration !== null ? $duration.' minutes' : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Route Covered</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $patrol->route_covered ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Observations</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $patrol->observations ?? '—' }}</td>
            </tr>
            <tr>
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Notes</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $patrol->notes ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

@endsection
