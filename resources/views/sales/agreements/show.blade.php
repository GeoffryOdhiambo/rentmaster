@extends('layouts.app')
@section('title', 'Agreement Details')
@section('page-breadcrumb', 'Real Estate / Agreements')
@section('page-title', 'Agreement Details')

@section('content')
@php $statusColors = ['draft'=>'#94a3b8','signed'=>'#0ea5e9','completed'=>'#10b981','cancelled'=>'#ef4444']; $color = $statusColors[$agreement->status] ?? '#94a3b8'; @endphp
<div style="display:flex;gap:0.75rem;margin-bottom:1.25rem;flex-wrap:wrap;">
    <a href="{{ route('sales.agreements.index') }}" style="background:#f1f5f9;color:#374151;padding:0.5rem 1rem;border-radius:6px;font-size:0.85rem;font-weight:600;text-decoration:none;">← Back</a>
    <a href="{{ route('sales.agreements.edit', $agreement) }}" style="background:#0f172a;color:#fff;padding:0.5rem 1rem;border-radius:6px;font-size:0.85rem;font-weight:600;text-decoration:none;">Edit</a>
    <form method="POST" action="{{ route('sales.agreements.destroy', $agreement) }}" onsubmit="return confirm('Delete this agreement?')">
        @csrf @method('DELETE')
        <button type="submit" style="background:#fef2f2;color:#ef4444;border:1px solid #fecaca;padding:0.5rem 1rem;border-radius:6px;font-size:0.85rem;font-weight:600;cursor:pointer;">Delete</button>
    </form>
</div>
<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.5rem;max-width:720px;">
    <table style="width:100%;font-size:0.875rem;border-collapse:collapse;">
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;width:40%;">Listing</td><td style="padding:0.625rem 0.5rem;font-weight:500;">{{ $agreement->listing?->title ?? '—' }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Buyer</td><td style="padding:0.625rem 0.5rem;font-weight:500;">{{ $agreement->buyer?->name ?? '—' }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Agreed Price</td><td style="padding:0.625rem 0.5rem;font-weight:700;font-size:1rem;">KES {{ number_format($agreement->agreed_price, 2) }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Commission Rate</td><td style="padding:0.625rem 0.5rem;">{{ $agreement->commission_rate }}%</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Commission Amount</td><td style="padding:0.625rem 0.5rem;font-weight:600;">KES {{ number_format($agreement->commission_amount, 2) }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Agreement Date</td><td style="padding:0.625rem 0.5rem;">{{ \Carbon\Carbon::parse($agreement->agreement_date)->format('d M Y') }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Completion Date</td><td style="padding:0.625rem 0.5rem;">{{ $agreement->completion_date ? \Carbon\Carbon::parse($agreement->completion_date)->format('d M Y') : '—' }}</td></tr>
        <tr style="border-bottom:1px solid #f1f5f9;"><td style="padding:0.625rem 0.5rem;color:#64748b;">Status</td><td style="padding:0.625rem 0.5rem;"><span style="padding:0.25rem 0.625rem;border-radius:8px;font-size:0.75rem;font-weight:600;background:{{ $color }}20;color:{{ $color }};text-transform:capitalize;">{{ str_replace('_',' ',$agreement->status) }}</span></td></tr>
        @if($agreement->notes)
        <tr><td style="padding:0.625rem 0.5rem;color:#64748b;vertical-align:top;">Notes</td><td style="padding:0.625rem 0.5rem;">{{ $agreement->notes }}</td></tr>
        @endif
    </table>
</section>
@endsection
