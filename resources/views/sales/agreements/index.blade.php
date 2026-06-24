@extends('layouts.app')
@section('title', 'Sales Agreements')
@section('page-breadcrumb', 'Real Estate')
@section('page-title', 'Sales Agreements')
@section('page-subtitle', 'Track property sale agreements and commissions')

@section('content')
<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.5rem;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
        <h2 style="font-size:1rem;font-weight:600;color:#0f172a;margin:0;">All Agreements</h2>
        <a href="{{ route('sales.agreements.create') }}" class="btn btn-primary" style="font-size:0.85rem;padding:0.5rem 1rem;border-radius:6px;background:#0f172a;color:#fff;text-decoration:none;">+ New Agreement</a>
    </div>
    @if(session('status'))
        <div class="alert" style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;">{{ session('status') }}</div>
    @endif
    <div class="table-wrapper" style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:0.875rem;">
            <thead>
                <tr style="border-bottom:2px solid #e2e8f0;">
                    <th style="text-align:left;padding:0.625rem 0.75rem;color:#64748b;font-weight:600;white-space:nowrap;">Listing</th>
                    <th style="text-align:left;padding:0.625rem 0.75rem;color:#64748b;font-weight:600;">Buyer</th>
                    <th style="text-align:left;padding:0.625rem 0.75rem;color:#64748b;font-weight:600;">Agreed Price</th>
                    <th style="text-align:left;padding:0.625rem 0.75rem;color:#64748b;font-weight:600;">Commission</th>
                    <th style="text-align:left;padding:0.625rem 0.75rem;color:#64748b;font-weight:600;">Date</th>
                    <th style="text-align:left;padding:0.625rem 0.75rem;color:#64748b;font-weight:600;">Status</th>
                    <th style="text-align:right;padding:0.625rem 0.75rem;color:#64748b;font-weight:600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agreements as $agreement)
                @php
                    $statusColors = ['draft'=>'#94a3b8','signed'=>'#0ea5e9','completed'=>'#10b981','cancelled'=>'#ef4444'];
                    $color = $statusColors[$agreement->status] ?? '#94a3b8';
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td data-label="Listing" style="padding:0.75rem;">{{ $agreement->listing?->title ?? '—' }}</td>
                    <td data-label="Buyer" style="padding:0.75rem;">{{ $agreement->buyer?->name ?? '—' }}</td>
                    <td data-label="Agreed Price" style="padding:0.75rem;font-weight:600;">KES {{ number_format($agreement->agreed_price, 2) }}</td>
                    <td data-label="Commission" style="padding:0.75rem;">KES {{ number_format($agreement->commission_amount, 2) }}</td>
                    <td data-label="Date" style="padding:0.75rem;">{{ \Carbon\Carbon::parse($agreement->agreement_date)->format('d M Y') }}</td>
                    <td data-label="Status" style="padding:0.75rem;">
                        <span style="padding:0.25rem 0.625rem;border-radius:8px;font-size:0.75rem;font-weight:600;background:{{ $color }}20;color:{{ $color }};text-transform:capitalize;">{{ str_replace('_',' ',$agreement->status) }}</span>
                    </td>
                    <td data-label="Actions" style="padding:0.75rem;text-align:right;">
                        <div style="display:flex;gap:0.375rem;justify-content:flex-end;">
                            <a href="{{ route('sales.agreements.show', $agreement) }}" class="icon-button" title="View" style="width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;color:#64748b;text-decoration:none;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>
                            <a href="{{ route('sales.agreements.edit', $agreement) }}" class="icon-button" title="Edit" style="width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;color:#64748b;text-decoration:none;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                            </a>
                            <form method="POST" action="{{ route('sales.agreements.destroy', $agreement) }}" style="display:inline;" onsubmit="return confirm('Delete this agreement?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-button" title="Delete" style="width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #fecaca;color:#ef4444;background:none;cursor:pointer;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4h6v2"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="padding:2rem;text-align:center;color:#94a3b8;">No agreements yet. <a href="{{ route('sales.agreements.create') }}" style="color:#0ea5e9;">Create one</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
