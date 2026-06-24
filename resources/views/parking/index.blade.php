@extends('layouts.app')

@section('title', 'Parking Slots')
@section('page-title', 'Parking Slots')
@section('page-subtitle', 'Manage property parking spaces')
@section('page-breadcrumb', 'Parking')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:1.5rem;">
    <section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.25rem 1.5rem;">
        <div style="font-size:0.78rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;">Available</div>
        <div style="font-family:'Sora',sans-serif;font-size:2rem;font-weight:700;color:#10b981;">{{ $availableCount ?? 0 }}</div>
    </section>
    <section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.25rem 1.5rem;">
        <div style="font-size:0.78rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;">Occupied</div>
        <div style="font-family:'Sora',sans-serif;font-size:2rem;font-weight:700;color:#0ea5e9;">{{ $occupiedCount ?? 0 }}</div>
    </section>
    <section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.25rem 1.5rem;">
        <div style="font-size:0.78rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;">Reserved</div>
        <div style="font-family:'Sora',sans-serif;font-size:2rem;font-weight:700;color:#f0b429;">{{ $reservedCount ?? 0 }}</div>
    </section>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:600;color:#0f172a;margin:0;">All Parking Slots</h2>
        <a href="{{ route('parking.create') }}" class="btn btn-primary" style="display:flex;align-items:center;gap:0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Parking Slot
        </a>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Slot Number</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Type</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Property</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Status</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Assigned Tenant</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Monthly Fee</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parkingSlots as $slot)
                @php
                    $statusColors = [
                        'available' => ['bg'=>'#d1fae5','color'=>'#065f46'],
                        'occupied'  => ['bg'=>'#dbeafe','color'=>'#1e40af'],
                        'reserved'  => ['bg'=>'#fef3c7','color'=>'#92400e'],
                    ];
                    $sc = $statusColors[$slot->status] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td data-label="Slot Number" style="padding:0.9rem 1rem;color:#0f172a;font-weight:500;">{{ $slot->slot_number }}</td>
                    <td data-label="Type" style="padding:0.9rem 1rem;color:#334155;text-transform:capitalize;">{{ ucwords(str_replace('_',' ',$slot->type)) }}</td>
                    <td data-label="Property" style="padding:0.9rem 1rem;color:#334155;">{{ $slot->property->name ?? '—' }}</td>
                    <td data-label="Status" style="padding:0.9rem 1rem;">
                        <span style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:0.25rem 0.65rem;border-radius:999px;font-size:0.78rem;font-weight:600;text-transform:capitalize;">{{ $slot->status }}</span>
                    </td>
                    <td data-label="Assigned Tenant" style="padding:0.9rem 1rem;color:#334155;">{{ $slot->resident->full_name ?? '—' }}</td>
                    <td data-label="Monthly Fee" style="padding:0.9rem 1rem;color:#334155;">{{ $slot->monthly_fee ? 'KES '.number_format($slot->monthly_fee,2) : '—' }}</td>
                    <td data-label="Actions" style="padding:0.9rem 1rem;">
                        <div style="display:flex;gap:0.4rem;">
                            <a href="{{ route('parking.edit', $slot) }}" class="icon-button" title="Edit" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                            </a>
                            <form method="POST" action="{{ route('parking.destroy', $slot) }}" style="display:inline;" onsubmit="return confirm('Delete this parking slot?')">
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
                    <td colspan="7" style="padding:2.5rem;text-align:center;color:#64748b;">No parking slots found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
</section>

@endsection
