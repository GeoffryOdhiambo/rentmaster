@extends('layouts.app')

@section('title', 'Visitor Log')
@section('page-title', 'Visitor Log')
@section('page-subtitle', 'Track visitors and deliveries')
@section('page-breadcrumb', 'Visitors')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-bottom:1.5rem;">
    <section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.25rem 1.5rem;">
        <div style="font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;">Active Visitors</div>
        <div style="font-family:'Sora',sans-serif;font-size:2rem;font-weight:700;color:#0ea5e9;">{{ $activeCount ?? 0 }}</div>
        <div style="font-size:0.82rem;color:#64748b;margin-top:0.25rem;">Currently checked in</div>
    </section>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;margin-bottom:1.5rem;padding:1.25rem 1.5rem;">
    <form method="GET" action="{{ route('visitors.index') }}" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;">
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:160px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Type</span>
            <select name="type" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All Types</option>
                <option value="visitor" {{ request('type')=='visitor'?'selected':'' }}>Visitor</option>
                <option value="delivery" {{ request('type')=='delivery'?'selected':'' }}>Delivery</option>
            </select>
        </label>
        <label style="display:flex;flex-direction:row;align-items:center;gap:0.5rem;padding-top:1.4rem;">
            <input type="checkbox" name="active_only" value="1" {{ request('active_only') ? 'checked' : '' }} style="width:16px;height:16px;accent-color:#0ea5e9;">
            <span style="font-size:0.875rem;font-weight:500;color:#374151;">Active only</span>
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('visitors.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</section>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:600;color:#0f172a;margin:0;">Visitor Log</h2>
        <a href="{{ route('visitors.create') }}" class="btn btn-primary" style="display:flex;align-items:center;gap:0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Check In Visitor
        </a>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Name</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Phone</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Vehicle Reg</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Host</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Property</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Type</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Check In</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Check Out</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Badge</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitors as $visitor)
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td data-label="Name" style="padding:0.9rem 1rem;color:#0f172a;font-weight:500;">{{ $visitor->visitor_name }}</td>
                    <td data-label="Phone" style="padding:0.9rem 1rem;color:#334155;">{{ $visitor->phone ?? '—' }}</td>
                    <td data-label="Vehicle Reg" style="padding:0.9rem 1rem;color:#334155;">{{ $visitor->vehicle_registration ?? '—' }}</td>
                    <td data-label="Host" style="padding:0.9rem 1rem;color:#334155;">{{ $visitor->host->full_name ?? $visitor->host_name ?? '—' }}</td>
                    <td data-label="Property" style="padding:0.9rem 1rem;color:#334155;">{{ $visitor->property->name ?? '—' }}</td>
                    <td data-label="Type" style="padding:0.9rem 1rem;">
                        <span style="background:{{ $visitor->visitor_type=='delivery' ? '#fef3c7' : '#dbeafe' }};color:{{ $visitor->visitor_type=='delivery' ? '#92400e' : '#1e40af' }};padding:0.25rem 0.65rem;border-radius:999px;font-size:0.78rem;font-weight:600;text-transform:capitalize;">{{ $visitor->visitor_type }}</span>
                    </td>
                    <td data-label="Check In" style="padding:0.9rem 1rem;color:#334155;font-size:0.88rem;">{{ $visitor->check_in_at ? \Carbon\Carbon::parse($visitor->check_in_at)->format('d M H:i') : '—' }}</td>
                    <td data-label="Check Out" style="padding:0.9rem 1rem;color:#334155;font-size:0.88rem;">
                        @if($visitor->check_out_at)
                            {{ \Carbon\Carbon::parse($visitor->check_out_at)->format('d M H:i') }}
                        @else
                            <span style="background:#d1fae5;color:#065f46;padding:0.2rem 0.55rem;border-radius:999px;font-size:0.75rem;font-weight:600;">Active</span>
                        @endif
                    </td>
                    <td data-label="Badge" style="padding:0.9rem 1rem;color:#334155;">{{ $visitor->badge_number ?? '—' }}</td>
                    <td data-label="Actions" style="padding:0.9rem 1rem;">
                        <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                            <a href="{{ route('visitors.show', $visitor) }}" class="icon-button" title="View" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>
                            @if(!$visitor->check_out_at)
                            <form method="POST" action="{{ route('visitors.checkout', $visitor) }}" style="display:inline;">
                                @csrf
                                <button type="submit" title="Check Out" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #a7f3d0;background:#fff;color:#059669;cursor:pointer;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                                </button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('visitors.destroy', $visitor) }}" style="display:inline;" onsubmit="return confirm('Delete this visitor record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-button" title="Delete" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #fecaca;background:#fff;color:#dc2626;cursor:pointer;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4h6v2"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="padding:2.5rem;text-align:center;color:#64748b;">No visitor records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
</section>

@endsection
