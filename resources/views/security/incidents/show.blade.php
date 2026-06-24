@extends('layouts.app')

@section('title', 'Incident Details')
@section('page-title', 'Incident Details')
@section('page-subtitle', 'View security incident record')
@section('page-breadcrumb', 'Security / Incidents / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

@php
    $statusColors = [
        'open'          => ['bg'=>'#fee2e2','color'=>'#991b1b'],
        'investigating' => ['bg'=>'#fef3c7','color'=>'#92400e'],
        'resolved'      => ['bg'=>'#d1fae5','color'=>'#065f46'],
    ];
    $sc = $statusColors[$incident->status] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
@endphp

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('security.incidents.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('security.incidents.edit', $incident) }}" class="btn btn-primary">Edit Incident</a>
    <form method="POST" action="{{ route('security.incidents.destroy', $incident) }}" style="display:inline;" onsubmit="return confirm('Delete this incident?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;margin-bottom:1.5rem;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $incident->title }}</h2>
            <div style="color:#64748b;font-size:0.9rem;">{{ ucwords(str_replace('_',' ',$incident->type)) }} · {{ $incident->property->name ?? '' }}</div>
        </div>
        <span style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:0.35rem 0.9rem;border-radius:999px;font-size:0.85rem;font-weight:600;text-transform:capitalize;">{{ str_replace('_',' ',$incident->status) }}</span>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Property</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $incident->property->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Type</td>
                <td style="padding:0.85rem 0;color:#0f172a;text-transform:capitalize;">{{ ucwords(str_replace('_',' ',$incident->type)) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Reported By</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $incident->reported_by ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Occurred At</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $incident->occurred_at ? \Carbon\Carbon::parse($incident->occurred_at)->format('d M Y H:i') : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Description</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $incident->description }}</td>
            </tr>
        </tbody>
    </table>
</section>

@if($incident->status === 'resolved')
<section class="card" style="border-radius:8px;border:1px solid #a7f3d0;background:#f0fdf4;padding:1.5rem;">
    <h3 style="font-family:'Sora',sans-serif;font-size:1rem;font-weight:600;color:#065f46;margin:0 0 1rem;">Resolution</h3>
    <p style="color:#134e4a;white-space:pre-line;margin:0;">{{ $incident->resolution_notes ?? 'No resolution notes provided.' }}</p>
</section>
@endif

@endsection
