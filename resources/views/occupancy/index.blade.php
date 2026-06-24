@extends('layouts.app')
@section('title', 'Occupancy Board')
@section('page-breadcrumb', 'Property')
@section('page-title', 'Occupancy Board')
@section('page-subtitle', 'Live view of all units across your properties')

@section('content')

@if(session('status'))
<div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:0.875rem 1.25rem;border-radius:6px;margin-bottom:1.5rem;font-size:0.9rem;display:flex;align-items:center;gap:0.625rem;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    {{ session('status') }}
</div>
@endif

{{-- KPI STATS --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:1rem;margin-bottom:2rem;">
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #0f172a;">
        <div style="font-size:0.75rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.5rem;">Total Units</div>
        <div style="font-family:'Sora',sans-serif;font-size:2.25rem;font-weight:700;color:#0f172a;line-height:1;">{{ $stats['total'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #0ea5e9;">
        <div style="font-size:0.75rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.5rem;">Occupied</div>
        <div style="font-family:'Sora',sans-serif;font-size:2.25rem;font-weight:700;color:#0ea5e9;line-height:1;">{{ $stats['occupied'] }}</div>
        @if($stats['total'] > 0)
        <div style="font-size:0.75rem;color:#94a3b8;margin-top:0.375rem;">{{ round(($stats['occupied']/$stats['total'])*100) }}% occupancy</div>
        @endif
    </div>
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #10b981;">
        <div style="font-size:0.75rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.5rem;">Vacant</div>
        <div style="font-family:'Sora',sans-serif;font-size:2.25rem;font-weight:700;color:#10b981;line-height:1;">{{ $stats['vacant'] }}</div>
        <div style="font-size:0.75rem;color:#94a3b8;margin-top:0.375rem;">Available to assign</div>
    </div>
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #f59e0b;">
        <div style="font-size:0.75rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.5rem;">Reserved</div>
        <div style="font-family:'Sora',sans-serif;font-size:2.25rem;font-weight:700;color:#f59e0b;line-height:1;">{{ $stats['reserved'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1.25rem 1.5rem;border-top:3px solid #ef4444;">
        <div style="font-size:0.75rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.5rem;">Maintenance</div>
        <div style="font-family:'Sora',sans-serif;font-size:2.25rem;font-weight:700;color:#ef4444;line-height:1;">{{ $stats['maintenance'] }}</div>
    </div>
</div>

{{-- LEGEND --}}
<div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <span style="font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;">Legend:</span>
    @foreach([['#10b981','Vacant'],['#0ea5e9','Occupied'],['#f59e0b','Reserved'],['#ef4444','Maintenance']] as [$color,$label])
    <div style="display:flex;align-items:center;gap:0.375rem;font-size:0.8rem;color:#64748b;">
        <div style="width:12px;height:12px;border-radius:3px;background:{{ $color }};"></div>
        {{ $label }}
    </div>
    @endforeach
</div>

{{-- PROPERTIES --}}
@forelse($properties as $property)
<section style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:1.75rem;overflow:hidden;">

    {{-- Property Header --}}
    <div style="padding:1.25rem 1.75rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.75rem;">
        <div style="display:flex;align-items:center;gap:0.875rem;">
            <div style="width:40px;height:40px;border-radius:6px;background:#0f172a;display:flex;align-items:center;justify-content:center;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 22h18"/><path d="M6 22V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v18"/><path d="M9 8h2"/><path d="M13 8h2"/><path d="M9 12h2"/><path d="M13 12h2"/></svg>
            </div>
            <div>
                <h2 style="font-family:'Sora',sans-serif;font-size:1.05rem;font-weight:700;color:#0f172a;margin:0;">{{ $property->name }}</h2>
                <div style="font-size:0.8rem;color:#94a3b8;margin-top:0.15rem;">{{ $property->location ?? '' }}</div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:0.75rem;">
            @php
                $propUnits = $property->units;
                $propOccupied = $propUnits->where('occupancy_status','occupied')->count();
                $propTotal = $propUnits->count();
            @endphp
            <div style="font-size:0.82rem;color:#64748b;background:#f8fafc;padding:0.375rem 0.875rem;border-radius:8px;border:1px solid #e2e8f0;">
                <span style="font-weight:700;color:#0f172a;">{{ $propOccupied }}</span> / {{ $propTotal }} occupied
            </div>
            @if($propTotal > 0)
            <div style="width:80px;height:6px;background:#e2e8f0;border-radius:99px;overflow:hidden;">
                <div style="height:100%;width:{{ $propTotal > 0 ? round(($propOccupied/$propTotal)*100) : 0 }}%;background:#0ea5e9;border-radius:99px;"></div>
            </div>
            @endif
        </div>
    </div>

    @if($property->units->isEmpty())
    <div style="padding:3rem;text-align:center;color:#94a3b8;">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 0.75rem;display:block;opacity:0.4;"><path d="M4 21V5a2 2 0 0 1 2-2h8l6 6v12"/><path d="M14 3v6h6"/></svg>
        <div style="font-size:0.9rem;">No units added to this property yet.</div>
        <a href="{{ route('units.create') }}" style="color:#0ea5e9;font-size:0.85rem;font-weight:500;text-decoration:none;margin-top:0.5rem;display:inline-block;">+ Add units →</a>
    </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:1px;background:#f1f5f9;">
        @foreach($property->units as $unit)
        @php
            $isOccupied = $unit->occupancy_status === 'occupied';
            $isVacant   = $unit->occupancy_status === 'vacant';
            $isReserved = $unit->occupancy_status === 'reserved';
            $isMaint    = $unit->occupancy_status === 'maintenance';

            // Prefer directly-assigned resident; fall back to active lease resident
            $activeLease   = $unit->leases->first();
            $displayPerson = $unit->resident ?? $activeLease?->resident;
            $moveInDate    = $unit->resident?->move_in_date ?? $activeLease?->start_date;

            $borderColor = match($unit->occupancy_status) {
                'occupied'    => '#0ea5e9',
                'vacant'      => '#10b981',
                'reserved'    => '#f59e0b',
                'maintenance' => '#ef4444',
                default       => '#94a3b8',
            };
            $bgColor = match($unit->occupancy_status) {
                'occupied'    => '#f0f9ff',
                'vacant'      => '#f0fdf4',
                'reserved'    => '#fffbeb',
                'maintenance' => '#fef2f2',
                default       => '#f8fafc',
            };
            $statusLabel = match($unit->occupancy_status) {
                'occupied'    => 'Occupied',
                'vacant'      => 'Available',
                'reserved'    => 'Reserved',
                'maintenance' => 'Maintenance',
                default       => ucfirst($unit->occupancy_status),
            };
        @endphp
        <div style="background:{{ $bgColor }};padding:1.25rem;position:relative;border-left:3px solid {{ $borderColor }};">
            {{-- Status badge + Unit number --}}
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem;">
                <span style="font-family:'Sora',sans-serif;font-size:1.05rem;font-weight:700;color:#0f172a;">
                    Unit {{ $unit->unit_number }}
                </span>
                <span style="font-size:0.7rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:{{ $borderColor }};background:{{ $borderColor }}18;padding:0.2rem 0.5rem;border-radius:99px;">
                    {{ $statusLabel }}
                </span>
            </div>

            {{-- Type --}}
            @if($unit->type)
            <div style="font-size:0.78rem;color:#94a3b8;margin-bottom:0.625rem;text-transform:capitalize;">{{ $unit->type }}</div>
            @endif

            {{-- Person info (resident or lease tenant) --}}
            @if($displayPerson)
            <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;">
                <div style="width:28px;height:28px;border-radius:50%;background:#0f172a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <span style="font-size:0.7rem;font-weight:700;color:#fff;">{{ strtoupper(substr($displayPerson->name, 0, 1)) }}</span>
                </div>
                <div>
                    <div style="font-size:0.85rem;font-weight:600;color:#0f172a;">{{ $displayPerson->name }}</div>
                    @if($moveInDate)
                    <div style="font-size:0.72rem;color:#94a3b8;">Since {{ \Carbon\Carbon::parse($moveInDate)->format('M Y') }}</div>
                    @endif
                </div>
            </div>
            @if($unit->rent_amount)
            <div style="font-size:0.78rem;color:#64748b;margin-bottom:0.75rem;">
                KES {{ number_format($unit->rent_amount, 0) }} / mo
            </div>
            @endif
            @else
            <div style="font-size:0.82rem;color:#94a3b8;margin-bottom:0.75rem;font-style:italic;">
                {{ $isVacant ? 'Ready for assignment' : ($isReserved ? 'Being processed' : ($isOccupied ? 'Occupied' : 'Under maintenance')) }}
            </div>
            @if($unit->rent_amount)
            <div style="font-size:0.78rem;color:#64748b;margin-bottom:0.75rem;">
                KES {{ number_format($unit->rent_amount, 0) }} / mo
            </div>
            @endif
            @endif

            {{-- Actions --}}
            <div style="display:flex;gap:0.5rem;margin-top:0.625rem;">
                @if($isOccupied || $isReserved)
                    <a href="{{ route('occupancy.release', $unit) }}"
                       style="flex:1;text-align:center;padding:0.425rem 0;font-size:0.78rem;font-weight:600;border-radius:8px;border:1px solid #fecaca;color:#dc2626;background:#fff;text-decoration:none;">
                        Move Out
                    </a>
                    <a href="{{ route('occupancy.assign', $unit) }}"
                       style="flex:1;text-align:center;padding:0.425rem 0;font-size:0.78rem;font-weight:600;border-radius:8px;border:1px solid #e2e8f0;color:#475569;background:#fff;text-decoration:none;">
                        Reassign
                    </a>
                @elseif($isVacant)
                    <a href="{{ route('occupancy.assign', $unit) }}"
                       style="flex:1;text-align:center;padding:0.425rem 0;font-size:0.78rem;font-weight:700;border-radius:8px;background:#0f172a;color:#fff;text-decoration:none;">
                        Assign Resident
                    </a>
                @elseif($isMaint)
                    <a href="{{ route('units.edit', $unit) }}"
                       style="flex:1;text-align:center;padding:0.425rem 0;font-size:0.78rem;font-weight:600;border-radius:8px;border:1px solid #e2e8f0;color:#475569;background:#fff;text-decoration:none;">
                        Update Status
                    </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</section>
@empty
<div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:4rem;text-align:center;">
    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" style="margin:0 auto 1rem;display:block;"><path d="M3 22h18"/><path d="M6 22V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v18"/></svg>
    <h3 style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:600;color:#0f172a;margin:0 0 0.5rem;">No properties yet</h3>
    <p style="color:#94a3b8;font-size:0.9rem;margin:0 0 1.25rem;">Add your first property to start managing occupancy.</p>
    <a href="{{ route('properties.create') }}" style="background:#0f172a;color:#fff;padding:0.625rem 1.25rem;border-radius:6px;font-size:0.875rem;font-weight:600;text-decoration:none;">Add Property</a>
</div>
@endforelse

@endsection
