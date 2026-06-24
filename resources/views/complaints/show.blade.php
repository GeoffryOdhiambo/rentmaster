@extends('layouts.app')

@section('title', 'Complaint Details')
@section('page-title', 'Complaint Details')
@section('page-subtitle', 'View complaint information')
@section('page-breadcrumb', 'Complaints / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

@php
    $priorityColors = [
        'urgent' => ['bg'=>'#fee2e2','color'=>'#991b1b'],
        'high'   => ['bg'=>'#ffedd5','color'=>'#9a3412'],
        'normal' => ['bg'=>'#dbeafe','color'=>'#1e40af'],
        'low'    => ['bg'=>'#f1f5f9','color'=>'#475569'],
    ];
    $statusColors = [
        'open'        => ['bg'=>'#fee2e2','color'=>'#991b1b'],
        'in_progress' => ['bg'=>'#fef3c7','color'=>'#92400e'],
        'resolved'    => ['bg'=>'#d1fae5','color'=>'#065f46'],
    ];
    $pc = $priorityColors[$complaint->priority] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
    $sc = $statusColors[$complaint->status] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
@endphp

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('complaints.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('complaints.edit', $complaint) }}" class="btn btn-primary">Edit Complaint</a>
    <form method="POST" action="{{ route('complaints.destroy', $complaint) }}" style="display:inline;" onsubmit="return confirm('Delete this complaint?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;margin-bottom:1.5rem;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $complaint->subject }}</h2>
            <div style="color:#64748b;font-size:0.9rem;">{{ ucwords(str_replace('_',' ',$complaint->type)) }} · {{ $complaint->property->name ?? '' }}</div>
        </div>
        <div style="display:flex;gap:0.65rem;flex-wrap:wrap;">
            <span style="background:{{ $pc['bg'] }};color:{{ $pc['color'] }};padding:0.3rem 0.85rem;border-radius:999px;font-size:0.82rem;font-weight:600;text-transform:capitalize;">{{ $complaint->priority }}</span>
            <span style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:0.3rem 0.85rem;border-radius:999px;font-size:0.82rem;font-weight:600;text-transform:capitalize;">{{ str_replace('_',' ',$complaint->status) }}</span>
        </div>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Resident</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $complaint->resident->full_name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Property</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $complaint->property->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Unit</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $complaint->unit->unit_number ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Type</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ ucwords(str_replace('_',' ',$complaint->type)) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Assigned To</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $complaint->assignedUser->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Date Logged</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $complaint->created_at ? $complaint->created_at->format('d M Y H:i') : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Description</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $complaint->description }}</td>
            </tr>
        </tbody>
    </table>
</section>

@if($complaint->resolved_at)
<section class="card" style="border-radius:8px;border:1px solid #a7f3d0;background:#f0fdf4;padding:1.5rem;">
    <h3 style="font-family:'Sora',sans-serif;font-size:1rem;font-weight:600;color:#065f46;margin:0 0 1rem;">Resolution</h3>
    <div style="margin-bottom:0.5rem;font-size:0.88rem;color:#64748b;">Resolved on {{ \Carbon\Carbon::parse($complaint->resolved_at)->format('d M Y H:i') }}</div>
    <p style="color:#134e4a;white-space:pre-line;margin:0;">{{ $complaint->resolution_notes ?? 'No resolution notes provided.' }}</p>
</section>
@endif

@endsection
