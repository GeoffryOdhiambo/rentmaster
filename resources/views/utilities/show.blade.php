@extends('layouts.app')

@section('title', 'Utility Reading Details')
@section('page-title', 'Utility Reading')
@section('page-subtitle', 'View meter reading details')
@section('page-breadcrumb', 'Utilities / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

@php
    $consumed = ($reading->current_reading ?? 0) - ($reading->previous_reading ?? 0);
    $amount = max(0, $consumed) * ($reading->rate_per_unit ?? 0);
    $typeColors = [
        'water'       => ['bg'=>'#dbeafe','color'=>'#1e40af'],
        'electricity' => ['bg'=>'#fef3c7','color'=>'#92400e'],
        'gas'         => ['bg'=>'#d1fae5','color'=>'#065f46'],
    ];
    $tc = $typeColors[$reading->utility_type] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
@endphp

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('utilities.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('utilities.edit', $reading) }}" class="btn btn-primary">Edit Reading</a>
    <form method="POST" action="{{ route('utilities.destroy', $reading) }}" style="display:inline;" onsubmit="return confirm('Delete this reading?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete</button>
    </form>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $reading->unit->unit_number ?? 'Unit' }} — {{ ucfirst($reading->utility_type) }}</h2>
            <div style="color:#64748b;font-size:0.9rem;">{{ $reading->unit->property->name ?? '' }}</div>
        </div>
        <span style="background:{{ $tc['bg'] }};color:{{ $tc['color'] }};padding:0.35rem 0.9rem;border-radius:999px;font-size:0.85rem;font-weight:600;text-transform:capitalize;">{{ $reading->utility_type }}</span>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:1.5rem;padding:1rem;background:#f8fafc;border-radius:6px;">
        <div>
            <div style="font-size:0.78rem;color:#64748b;font-weight:500;margin-bottom:0.3rem;">Consumed Units</div>
            <div style="font-family:'Sora',sans-serif;font-size:1.5rem;font-weight:700;color:#0f172a;">{{ number_format(max(0,$consumed), 2) }}</div>
        </div>
        <div>
            <div style="font-size:0.78rem;color:#64748b;font-weight:500;margin-bottom:0.3rem;">Total Amount</div>
            <div style="font-family:'Sora',sans-serif;font-size:1.5rem;font-weight:700;color:#0ea5e9;">KES {{ number_format($amount, 2) }}</div>
        </div>
        <div>
            <div style="font-size:0.78rem;color:#64748b;font-weight:500;margin-bottom:0.3rem;">Billed</div>
            <div style="margin-top:0.4rem;">
                @if($reading->is_billed)
                    <span style="background:#d1fae5;color:#065f46;padding:0.3rem 0.75rem;border-radius:999px;font-size:0.82rem;font-weight:600;">Yes</span>
                @else
                    <span style="background:#fef3c7;color:#92400e;padding:0.3rem 0.75rem;border-radius:999px;font-size:0.82rem;font-weight:600;">No</span>
                @endif
            </div>
        </div>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:200px;font-size:0.9rem;">Unit</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $reading->unit->unit_number ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Property</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $reading->unit->property->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Previous Reading</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ number_format($reading->previous_reading, 2) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Current Reading</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ number_format($reading->current_reading, 2) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Rate Per Unit</td>
                <td style="padding:0.85rem 0;color:#0f172a;">KES {{ number_format($reading->rate_per_unit, 2) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Reading Date</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $reading->reading_date ? \Carbon\Carbon::parse($reading->reading_date)->format('d M Y') : '—' }}</td>
            </tr>
            <tr>
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Notes</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $reading->notes ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

@endsection
