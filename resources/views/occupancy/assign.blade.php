@extends('layouts.app')
@section('title', 'Assign Resident')
@section('page-breadcrumb', 'Occupancy Board')
@section('page-title', 'Assign Resident to Unit')
@section('page-subtitle', 'Move a resident into unit ' . $unit->unit_number)

@section('content')

<div style="display:flex;gap:0.75rem;margin-bottom:1.5rem;">
    <a href="{{ route('occupancy.index') }}" style="display:inline-flex;align-items:center;gap:0.375rem;background:#f1f5f9;color:#374151;padding:0.5rem 1rem;border-radius:6px;font-size:0.85rem;font-weight:600;text-decoration:none;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Board
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start;">

    {{-- FORM --}}
    <section style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">
        <div style="padding:1.5rem 1.75rem;border-bottom:1px solid #f1f5f9;">
            <h2 style="font-family:'Sora',sans-serif;font-size:1.05rem;font-weight:700;color:#0f172a;margin:0;">Move-In Details</h2>
            <p style="font-size:0.85rem;color:#94a3b8;margin:0.3rem 0 0;">Select the resident and confirm their move-in date.</p>
        </div>
        <div style="padding:1.75rem;">
            <form method="POST" action="{{ route('occupancy.assign.save', $unit) }}">
                @csrf
                @if($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:0.875rem 1rem;border-radius:6px;margin-bottom:1.25rem;font-size:0.875rem;">
                    <ul style="margin:0;padding-left:1.25rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
                @endif

                {{-- Resident select --}}
                <div style="margin-bottom:1.25rem;">
                    <label style="display:block;font-size:0.875rem;font-weight:600;color:#374151;margin-bottom:0.5rem;">
                        Select Resident / Tenant <span style="color:#dc2626;">*</span>
                    </label>
                    @if($residents->isEmpty())
                    <div style="background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:0.875rem 1rem;border-radius:6px;font-size:0.875rem;">
                        No residents found.
                        <a href="{{ route('residents.create') }}" style="color:#0ea5e9;font-weight:600;margin-left:0.5rem;">Add a new resident →</a>
                    </div>
                    @else
                    <select name="resident_id" required style="width:100%;border:1px solid #e2e8f0;border-radius:6px;padding:0.7rem 0.875rem;font-size:0.9rem;color:#0f172a;background:#fff;outline:none;appearance:none;background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E\");background-repeat:no-repeat;background-position:right 0.875rem center;">
                        <option value="">Select a resident</option>
                        @foreach($residents as $resident)
                        <option value="{{ $resident->id }}" {{ old('resident_id') == $resident->id ? 'selected' : '' }}>
                            {{ $resident->name }}
                            @if($resident->mobile_number) · {{ $resident->mobile_number }} @endif
                            @if($resident->property_unit_id == $unit->id)
                                (current occupant)
                            @elseif($resident->property_unit_id)
                                (moving from unit {{ $resident->unit?->unit_number ?? $resident->property_unit_id }})
                            @endif
                        </option>
                        @endforeach
                    </select>
                    <div style="margin-top:0.5rem;font-size:0.78rem;color:#94a3b8;">
                        Selecting someone already in another unit will transfer them here and free their old unit.
                        <a href="{{ route('residents.create') }}" style="color:#0ea5e9;font-weight:500;margin-left:0.25rem;">Create new resident</a>
                    </div>
                    @endif
                </div>

                {{-- Move-in date --}}
                <div style="margin-bottom:1.25rem;">
                    <label style="display:block;font-size:0.875rem;font-weight:600;color:#374151;margin-bottom:0.5rem;">
                        Move-in Date <span style="color:#dc2626;">*</span>
                    </label>
                    <input type="date" name="move_in_date" value="{{ old('move_in_date', date('Y-m-d')) }}" required
                        style="width:100%;border:1px solid #e2e8f0;border-radius:6px;padding:0.7rem 0.875rem;font-size:0.9rem;color:#0f172a;outline:none;box-sizing:border-box;">
                </div>

                {{-- Notes --}}
                <div style="margin-bottom:1.75rem;">
                    <label style="display:block;font-size:0.875rem;font-weight:600;color:#374151;margin-bottom:0.5rem;">Notes (optional)</label>
                    <textarea name="notes" rows="3" placeholder="e.g. Keys handed over, meter reading noted..."
                        style="width:100%;border:1px solid #e2e8f0;border-radius:6px;padding:0.7rem 0.875rem;font-size:0.875rem;color:#0f172a;outline:none;resize:vertical;box-sizing:border-box;">{{ old('notes') }}</textarea>
                </div>

                <div style="display:flex;gap:0.75rem;">
                    <button type="submit" style="background:#0f172a;color:#fff;border:none;padding:0.7rem 1.5rem;border-radius:6px;font-size:0.9rem;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:0.5rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Confirm Move-In
                    </button>
                    <a href="{{ route('occupancy.index') }}" style="background:#f1f5f9;color:#374151;padding:0.7rem 1.25rem;border-radius:6px;font-size:0.9rem;font-weight:600;text-decoration:none;">Cancel</a>
                </div>
            </form>
        </div>
    </section>

    {{-- UNIT SUMMARY CARD --}}
    <div>
        <section style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;margin-bottom:1rem;">
            <div style="background:#0f172a;padding:1.25rem 1.5rem;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#94a3b8;margin-bottom:0.375rem;">Unit</div>
                <div style="font-family:'Sora',sans-serif;font-size:1.75rem;font-weight:800;color:#fff;line-height:1;">{{ $unit->unit_number }}</div>
                @if($unit->type)
                <div style="font-size:0.82rem;color:#94a3b8;margin-top:0.375rem;text-transform:capitalize;">{{ $unit->type }}</div>
                @endif
            </div>
            <div style="padding:1.25rem 1.5rem;">
                <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
                    <tr style="border-bottom:1px solid #f8fafc;">
                        <td style="padding:0.5rem 0;color:#94a3b8;font-weight:500;">Property</td>
                        <td style="padding:0.5rem 0;color:#0f172a;font-weight:600;text-align:right;">{{ $unit->property?->name ?? '—' }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f8fafc;">
                        <td style="padding:0.5rem 0;color:#94a3b8;font-weight:500;">Status</td>
                        <td style="padding:0.5rem 0;text-align:right;">
                            @php $statusColors=['occupied'=>['#dbeafe','#1e40af'],'vacant'=>['#d1fae5','#065f46'],'reserved'=>['#fef3c7','#92400e'],'maintenance'=>['#fee2e2','#991b1b']]; $sc=$statusColors[$unit->occupancy_status]??['#f1f5f9','#475569']; @endphp
                            <span style="background:{{ $sc[0] }};color:{{ $sc[1] }};padding:0.2rem 0.6rem;border-radius:99px;font-size:0.72rem;font-weight:700;text-transform:capitalize;">{{ $unit->occupancy_status }}</span>
                        </td>
                    </tr>
                    @if($unit->rent_amount)
                    <tr>
                        <td style="padding:0.5rem 0;color:#94a3b8;font-weight:500;">Monthly</td>
                        <td style="padding:0.5rem 0;color:#0f172a;font-weight:600;text-align:right;">KES {{ number_format($unit->rent_amount,0) }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </section>
        @php
            $currentOccupant = $unit->resident?->name ?? $activeLease?->resident?->name;
        @endphp
        @if($currentOccupant)
        <section style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:1rem 1.25rem;">
            <div style="font-size:0.75rem;font-weight:700;color:#92400e;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;">Current Occupant</div>
            <div style="font-size:0.9rem;font-weight:600;color:#0f172a;">{{ $currentOccupant }}</div>
            <div style="font-size:0.8rem;color:#92400e;margin-top:0.25rem;">
                @if($activeLease) Active lease will be terminated. @else Assigning a new resident will move this person out. @endif
            </div>
        </section>
        @endif
    </div>

</div>
@endsection
