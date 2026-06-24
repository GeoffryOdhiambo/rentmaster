@extends('layouts.app')

@section('title', 'Asset Details')
@section('page-title', 'Asset Details')
@section('page-subtitle', 'View asset information')
@section('page-breadcrumb', 'Assets / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <a href="{{ route('assets.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('assets.edit', $asset) }}" class="btn btn-primary">Edit Asset</a>
    <form method="POST" action="{{ route('assets.destroy', $asset) }}" style="display:inline;" onsubmit="return confirm('Delete this asset?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete Asset</button>
    </form>
</div>

@php
    $conditionColors = [
        'good'           => ['bg'=>'#d1fae5','color'=>'#065f46'],
        'fair'           => ['bg'=>'#fef3c7','color'=>'#92400e'],
        'poor'           => ['bg'=>'#ffedd5','color'=>'#9a3412'],
        'out_of_service' => ['bg'=>'#fee2e2','color'=>'#991b1b'],
    ];
    $cc = $conditionColors[$asset->condition] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
@endphp

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.3rem;">{{ $asset->name }}</h2>
            <div style="color:#64748b;font-size:0.9rem;">{{ ucwords(str_replace('_',' ',$asset->category)) }} · {{ $asset->property->name ?? '' }}</div>
        </div>
        <span style="background:{{ $cc['bg'] }};color:{{ $cc['color'] }};padding:0.35rem 0.9rem;border-radius:999px;font-size:0.85rem;font-weight:600;text-transform:capitalize;">{{ str_replace('_',' ',$asset->condition) }}</span>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;width:220px;font-size:0.9rem;">Property</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $asset->property->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Category</td>
                <td style="padding:0.85rem 0;color:#0f172a;text-transform:capitalize;">{{ ucwords(str_replace('_',' ',$asset->category)) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Serial Number</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $asset->serial_number ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Purchase Date</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $asset->purchase_date ? \Carbon\Carbon::parse($asset->purchase_date)->format('d M Y') : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Purchase Cost</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $asset->purchase_cost ? 'KES '.number_format($asset->purchase_cost,2) : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Warranty Expiry</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $asset->warranty_expiry ? \Carbon\Carbon::parse($asset->warranty_expiry)->format('d M Y') : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Next Service Date</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $asset->next_service_date ? \Carbon\Carbon::parse($asset->next_service_date)->format('d M Y') : '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Service Interval</td>
                <td style="padding:0.85rem 0;color:#0f172a;">{{ $asset->service_interval_months ? $asset->service_interval_months.' months' : '—' }}</td>
            </tr>
            <tr>
                <td style="padding:0.85rem 0;font-weight:600;color:#374151;font-size:0.9rem;">Notes</td>
                <td style="padding:0.85rem 0;color:#334155;white-space:pre-line;">{{ $asset->notes ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

@endsection
