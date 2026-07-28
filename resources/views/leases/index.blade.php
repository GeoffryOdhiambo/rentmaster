@extends('layouts.app')

@section('title', 'Leases - RentalMaster')
@section('page-title', 'Leases')
@section('page-subtitle', 'Manage all lease agreements across rental blocks and gated estates.')
@section('page-breadcrumb', 'Leases')

@section('content')

@if(session('status'))
    <div class="alert">{{ session('status') }}</div>
@endif

{{-- Expiring soon alert --}}
@if(isset($expiringSoon) && $expiringSoon->count() > 0)
<div style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:1rem 1.25rem;margin-bottom:1rem;display:flex;gap:0.75rem;align-items:flex-start;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
    <div>
        <strong style="font-size:0.85rem;color:#92400e;">{{ $expiringSoon->count() }} lease{{ $expiringSoon->count()>1?'s':'' }} expiring within 60 days</strong>
        <div style="font-size:0.78rem;color:#78350f;margin-top:0.25rem;display:flex;flex-wrap:wrap;gap:0.4rem;">
            @foreach($expiringSoon as $el)
                <span style="background:#fef3c7;padding:0.15rem 0.5rem;border-radius:4px;">
                    {{ $el->resident->name ?? '—' }}
                    ({{ $el->unit->unit_number ?? '—' }},
                    {{ $el->unit->property->name ?? '' }})
                    · expires {{ \Carbon\Carbon::parse($el->end_date)->format('d M Y') }}
                </span>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Filters --}}
<section class="card" style="padding:1rem 1.25rem;margin-bottom:1rem;">
    <form method="GET" action="{{ route('leases.index') }}" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:flex-end;">
        <label style="display:flex;flex-direction:column;gap:0.25rem;flex:1;min-width:180px;">
            <span>Search tenant / resident</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name...">
        </label>
        <label style="display:flex;flex-direction:column;gap:0.25rem;min-width:150px;">
            <span>Status</span>
            <select name="status">
                <option value="">All statuses</option>
                <option value="active"      {{ request('status')==='active'?'selected':'' }}>Active</option>
                <option value="expired"     {{ request('status')==='expired'?'selected':'' }}>Expired</option>
                <option value="terminated"  {{ request('status')==='terminated'?'selected':'' }}>Terminated</option>
                <option value="renewed"     {{ request('status')==='renewed'?'selected':'' }}>Renewed</option>
            </select>
        </label>
        <label style="display:flex;flex-direction:column;gap:0.25rem;min-width:130px;">
            <span>Type</span>
            <select name="property_type">
                <option value="">All types</option>
                <option value="block"  {{ request('property_type')==='block'?'selected':'' }}>Rental Block</option>
                <option value="estate" {{ request('property_type')==='estate'?'selected':'' }}>Gated Estate</option>
            </select>
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('leases.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</section>

{{-- Table --}}
<section class="card">
    <div class="card-header">
        <div>
            <h2 style="margin:0;">All Leases</h2>
            <p class="muted">{{ $leases->count() }} lease{{ $leases->count()===1?'':'s' }} found.</p>
        </div>
        <a href="{{ route('leases.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            Add lease
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Tenant / Resident</th>
                    <th>Property</th>
                    <th>Unit / Plot</th>
                    <th>Period</th>
                    <th>Monthly</th>
                    <th>Deposit</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leases as $lease)
                @php
                    $isEstate = $lease->unit?->property?->isEstate() ?? false;
                    $statusColors = [
                        'active'     => 'background:#d1fae5;color:#065f46;',
                        'expired'    => 'background:#fee2e2;color:#991b1b;',
                        'terminated' => 'background:#f1f5f9;color:#475569;',
                        'renewed'    => 'background:#dbeafe;color:#1e40af;',
                    ];
                    $sc = $statusColors[$lease->status] ?? 'background:#f1f5f9;color:#475569;';
                @endphp
                <tr>
                    <td data-label="Type">
                        @if($isEstate)
                            <span style="display:inline-flex;align-items:center;gap:0.3rem;background:#d1fae5;color:#065f46;font-size:0.68rem;font-weight:700;padding:0.18rem 0.55rem;border-radius:999px;white-space:nowrap;">
                                <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                Estate
                            </span>
                        @else
                            <span style="display:inline-flex;align-items:center;gap:0.3rem;background:#dbeafe;color:#1e40af;font-size:0.68rem;font-weight:700;padding:0.18rem 0.55rem;border-radius:999px;white-space:nowrap;">
                                <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                Block
                            </span>
                        @endif
                    </td>
                    <td data-label="Tenant / Resident">
                        <div style="font-weight:600;">{{ $lease->resident->name ?? '—' }}</div>
                        <div style="font-size:0.72rem;color:#94a3b8;">{{ $isEstate ? 'Resident' : 'Tenant' }}</div>
                    </td>
                    <td data-label="Property" style="color:#475569;">{{ $lease->unit?->property?->name ?? '—' }}</td>
                    <td data-label="Unit / Plot">
                        <strong>{{ $lease->unit?->unit_number ?? '—' }}</strong>
                        <div style="font-size:0.72rem;color:#94a3b8;">{{ $isEstate ? 'Plot' : 'Unit' }}</div>
                    </td>
                    <td data-label="Period" style="white-space:nowrap;color:#475569;font-size:0.8rem;">
                        {{ $lease->start_date?->format('d M Y') ?? '—' }}<br>
                        <span style="color:#94a3b8;">to</span> {{ $lease->end_date?->format('d M Y') ?? '—' }}
                    </td>
                    <td data-label="Monthly" style="font-variant-numeric:tabular-nums;">KES {{ number_format($lease->rent_amount, 0) }}</td>
                    <td data-label="Deposit">
                        @if($lease->deposit_paid)
                            <span style="background:#d1fae5;color:#065f46;padding:0.18rem 0.55rem;border-radius:999px;font-size:0.72rem;font-weight:600;">Paid</span>
                        @else
                            <span style="background:#fee2e2;color:#991b1b;padding:0.18rem 0.55rem;border-radius:999px;font-size:0.72rem;font-weight:600;">Pending</span>
                        @endif
                    </td>
                    <td data-label="Status">
                        <span style="{{ $sc }}padding:0.18rem 0.6rem;border-radius:999px;font-size:0.72rem;font-weight:700;text-transform:capitalize;">{{ $lease->status }}</span>
                    </td>
                    <td data-label="Actions">
                        <div class="row-actions">
                            <a class="icon-button" href="{{ route('leases.show', $lease) }}" title="View">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                            <a class="icon-button" href="{{ route('leases.edit', $lease) }}" title="Edit">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('leases.destroy', $lease) }}" style="display:inline;" onsubmit="return confirm('Delete this lease?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-button" style="border-color:#fecaca;color:#dc2626;" title="Delete">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty-state" style="padding:2rem;text-align:center;">No leases found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection
