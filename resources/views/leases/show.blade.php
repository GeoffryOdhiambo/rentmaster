@extends('layouts.app')

@section('title', 'Lease Details')
@section('page-title', 'Lease Details')
@section('page-subtitle', 'View lease agreement information')
@section('page-breadcrumb', 'Leases / View')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

@php
    $daysUntilExpiry = $lease->end_date ? (int) round(now()->diffInDays(\Carbon\Carbon::parse($lease->end_date), false)) : null;
    if ($daysUntilExpiry !== null) {
        if ($daysUntilExpiry > 30) {
            $expiryBg = '#d1fae5'; $expiryColor = '#065f46'; $expiryLabel = $daysUntilExpiry . ' days remaining';
        } elseif ($daysUntilExpiry >= 1) {
            $expiryBg = '#fef3c7'; $expiryColor = '#92400e'; $expiryLabel = $daysUntilExpiry . ' days remaining';
        } else {
            $expiryBg = '#fee2e2'; $expiryColor = '#991b1b'; $expiryLabel = 'Expired ' . abs($daysUntilExpiry) . ' days ago';
        }
    }
    $statusColors = [
        'active'     => ['bg'=>'#d1fae5','color'=>'#065f46'],
        'expired'    => ['bg'=>'#fee2e2','color'=>'#991b1b'],
        'terminated' => ['bg'=>'#f1f5f9','color'=>'#475569'],
        'renewed'    => ['bg'=>'#dbeafe','color'=>'#1e40af'],
    ];
    $sc          = $statusColors[$lease->status] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
    $isEstate    = $lease->unit?->property?->isEstate() ?? false;
    $personLabel = $isEstate ? 'Resident' : 'Tenant';
    $unitLabel   = $isEstate ? 'Plot' : 'Unit';
@endphp

{{-- Action row with Print button --}}
<div class="action-row" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;align-items:center;">
    <a href="{{ route('leases.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('leases.edit', $lease) }}" class="btn btn-primary">Edit Lease</a>
    <button type="button" onclick="printLease()" class="btn btn-secondary" style="display:inline-flex;align-items:center;gap:0.4rem;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>
        </svg>
        Print
    </button>
    <form method="POST" action="{{ route('leases.destroy', $lease) }}" style="display:inline;" onsubmit="return confirm('Delete this lease? This action cannot be undone.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;">Delete Lease</button>
    </form>
</div>

<section class="card" id="lease-printable" style="border-radius:8px;border:1px solid #e2e8f0;padding:2rem;">

    {{-- Header: name + property, then status badges below --}}
    <div style="margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 0.25rem;">{{ $lease->resident->name ?? 'Lease' }}</h2>
        <div style="color:#64748b;font-size:0.875rem;margin-bottom:0.6rem;">{{ $lease->unit->unit_number ?? '' }} · {{ $lease->unit->property->name ?? '' }}</div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
            <span style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:0.25rem 0.75rem;border-radius:999px;font-size:0.78rem;font-weight:700;text-transform:capitalize;">{{ $lease->status }}</span>
            @if($daysUntilExpiry !== null)
            <span style="background:{{ $expiryBg }};color:{{ $expiryColor }};padding:0.25rem 0.75rem;border-radius:999px;font-size:0.78rem;font-weight:700;">{{ $expiryLabel }}</span>
            @endif
        </div>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;width:220px;font-size:0.875rem;">{{ $personLabel }}</td>
                <td style="padding:0.75rem 0;color:#0f172a;">{{ $lease->resident->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">{{ $unitLabel }}</td>
                <td style="padding:0.75rem 0;color:#0f172a;">{{ $lease->unit->unit_number ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">Property</td>
                <td style="padding:0.75rem 0;color:#0f172a;">{{ $lease->unit->property->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">Start Date</td>
                <td style="padding:0.75rem 0;color:#0f172a;">{{ $lease->start_date?->format('d M Y') ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">End Date</td>
                <td style="padding:0.75rem 0;color:#0f172a;">{{ $lease->end_date?->format('d M Y') ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">Rent Amount</td>
                <td style="padding:0.75rem 0;color:#0f172a;font-weight:600;">KES {{ number_format($lease->rent_amount, 2) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">Deposit Amount</td>
                <td style="padding:0.75rem 0;color:#0f172a;">KES {{ number_format($lease->deposit_amount ?? 0, 2) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">Deposit Status</td>
                <td style="padding:0.75rem 0;">
                    @if($lease->deposit_paid)
                        <span style="background:#d1fae5;color:#065f46;padding:0.2rem 0.65rem;border-radius:999px;font-size:0.78rem;font-weight:600;">Paid</span>
                    @else
                        <span style="background:#fee2e2;color:#991b1b;padding:0.2rem 0.65rem;border-radius:999px;font-size:0.78rem;font-weight:600;">Unpaid</span>
                    @endif
                </td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">Renewal Notice</td>
                <td style="padding:0.75rem 0;color:#0f172a;">{{ $lease->renewal_notice_days ?? 30 }} days</td>
            </tr>
            <tr style="border-bottom:1px solid #f8fafc;">
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">Terms</td>
                <td style="padding:0.75rem 0;color:#334155;white-space:pre-line;">{{ $lease->terms ?? '—' }}</td>
            </tr>
            <tr>
                <td style="padding:0.75rem 0;font-weight:600;color:#374151;font-size:0.875rem;">Notes</td>
                <td style="padding:0.75rem 0;color:#334155;white-space:pre-line;">{{ $lease->notes ?? '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>

@endsection

@push('scripts')
<script>
function printLease() {
    const content = document.getElementById('lease-printable').innerHTML;
    const win = window.open('', '_blank', 'width=800,height=700');
    win.document.write(`<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Lease — {{ addslashes($lease->resident->name ?? 'Details') }}</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #0f172a; padding: 2rem 2.5rem; }
  h2  { font-size: 1.15rem; font-weight: 700; margin-bottom: 0.2rem; }
  .badge { display: inline-block; padding: 0.2rem 0.65rem; border-radius: 999px; font-size: 0.72rem; font-weight: 700; }
  table { width: 100%; border-collapse: collapse; margin-top: 1.25rem; }
  td   { padding: 0.6rem 0; border-bottom: 1px solid #f1f5f9; font-size: 0.85rem; vertical-align: top; }
  td:first-child { font-weight: 600; color: #374151; width: 200px; }
  td:last-child  { color: #1e293b; }
  .sub { color: #64748b; font-size: 0.8rem; margin-bottom: 0.5rem; }
  .badges { display: flex; gap: 0.4rem; flex-wrap: wrap; margin-top: 0.5rem; }
  @media print { body { padding: 1rem; } }
</style>
</head>
<body>
${content}
<script>window.onload=function(){ window.focus(); window.print(); window.close(); };<\/script>
</body>
</html>`);
    win.document.close();
}
</script>
@endpush
