@extends('layouts.app')
@section('title', 'Parking Slot')
@section('page-breadcrumb', 'Parking')
@section('page-title', 'Parking Slot Details')

@section('content')
<div style="display:flex;gap:0.75rem;margin-bottom:1.25rem;flex-wrap:wrap;">
    <a href="{{ route('parking.index') }}" style="background:#f1f5f9;color:#374151;padding:0.5rem 1rem;border-radius:6px;font-size:0.85rem;font-weight:600;text-decoration:none;">← Back</a>
    <a href="{{ route('parking.edit', $slot) }}" style="background:#0f172a;color:#fff;padding:0.5rem 1rem;border-radius:6px;font-size:0.85rem;font-weight:600;text-decoration:none;">Edit</a>
    <form method="POST" action="{{ route('parking.destroy', $slot) }}" onsubmit="return confirm('Delete this parking slot?')">
        @csrf @method('DELETE')
        <button type="submit" style="background:#fef2f2;color:#ef4444;border:1px solid #fecaca;padding:0.5rem 1rem;border-radius:6px;font-size:0.85rem;font-weight:600;cursor:pointer;">Delete</button>
    </form>
</div>
@if(session('status'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;">{{ session('status') }}</div>
@endif
@php
    $statusColors = ['available'=>['#d1fae5','#065f46'],'occupied'=>['#dbeafe','#1e40af'],'reserved'=>['#fef3c7','#92400e']];
    $sc = $statusColors[$slot->status] ?? ['#f1f5f9','#475569'];
@endphp
<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.5rem;max-width:600px;">
    <table style="width:100%;font-size:0.875rem;border-collapse:collapse;">
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;width:40%;">Slot Number</td><td style="padding:0.625rem 0.5rem;font-weight:600;font-size:1rem;">{{ $slot->slot_number }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Type</td><td style="padding:0.625rem 0.5rem;">{{ ucfirst($slot->type) }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Property</td><td style="padding:0.625rem 0.5rem;">{{ $slot->property?->name ?? '—' }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Status</td><td style="padding:0.625rem 0.5rem;"><span style="padding:0.25rem 0.625rem;border-radius:8px;font-size:0.75rem;font-weight:600;background:{{ $sc[0] }};color:{{ $sc[1] }};text-transform:capitalize;">{{ $slot->status }}</span></td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Assigned Tenant</td><td style="padding:0.625rem 0.5rem;">{{ $slot->resident?->name ?? '—' }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Monthly Fee</td><td style="padding:0.625rem 0.5rem;">{{ $slot->monthly_fee ? 'KES '.number_format($slot->monthly_fee,2) : '—' }}</td></tr>
        @if($slot->notes)
        <tr><td style="padding:0.625rem 0.5rem;color:#64748b;vertical-align:top;">Notes</td><td style="padding:0.625rem 0.5rem;">{{ $slot->notes }}</td></tr>
        @endif
    </table>
</section>
@endsection
