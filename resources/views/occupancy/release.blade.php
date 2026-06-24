@extends('layouts.app')
@section('title', 'Move Out')
@section('page-breadcrumb', 'Occupancy Board')
@section('page-title', 'Process Move-Out')
@section('page-subtitle', 'Record departure and release unit back to available')

@section('content')

@php
    $person    = $unit->resident ?? $activeLease?->resident;
    $moveInDate = $unit->resident?->move_in_date ?? $activeLease?->start_date;
@endphp

<div style="display:flex;gap:0.75rem;margin-bottom:1.5rem;">
    <a href="{{ route('occupancy.index') }}" style="display:inline-flex;align-items:center;gap:0.375rem;background:#f1f5f9;color:#374151;padding:0.5rem 1rem;border-radius:6px;font-size:0.85rem;font-weight:600;text-decoration:none;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Board
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start;">

    {{-- FORM --}}
    <section style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">
        <div style="padding:1.5rem 1.75rem;border-bottom:1px solid #f1f5f9;background:#fef2f2;">
            <div style="display:flex;align-items:center;gap:0.75rem;">
                <div style="width:36px;height:36px;border-radius:6px;background:#fee2e2;display:flex;align-items:center;justify-content:center;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </div>
                <div>
                    <h2 style="font-family:'Sora',sans-serif;font-size:1.05rem;font-weight:700;color:#0f172a;margin:0;">Move-Out: {{ $person?->name ?? 'Occupant' }}</h2>
                    <p style="font-size:0.82rem;color:#94a3b8;margin:0.2rem 0 0;">Unit {{ $unit->unit_number }} · {{ $unit->property?->name }}</p>
                </div>
            </div>
        </div>
        <div style="padding:1.75rem;">
            <form method="POST" action="{{ route('occupancy.release.save', $unit) }}">
                @csrf
                @if($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:0.875rem 1rem;border-radius:6px;margin-bottom:1.25rem;font-size:0.875rem;">
                    <ul style="margin:0;padding-left:1.25rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
                @endif

                <div style="margin-bottom:1.25rem;">
                    <label style="display:block;font-size:0.875rem;font-weight:600;color:#374151;margin-bottom:0.5rem;">
                        Move-out Date <span style="color:#dc2626;">*</span>
                    </label>
                    <input type="date" name="move_out_date" value="{{ old('move_out_date', date('Y-m-d')) }}" required
                        style="width:100%;border:1px solid #e2e8f0;border-radius:6px;padding:0.7rem 0.875rem;font-size:0.9rem;color:#0f172a;outline:none;box-sizing:border-box;">
                </div>

                <div style="margin-bottom:1.75rem;">
                    <label style="display:block;font-size:0.875rem;font-weight:600;color:#374151;margin-bottom:0.5rem;">Notes (optional)</label>
                    <textarea name="notes" rows="3" placeholder="e.g. Keys returned, final meter reading, deposit status..."
                        style="width:100%;border:1px solid #e2e8f0;border-radius:6px;padding:0.7rem 0.875rem;font-size:0.875rem;color:#0f172a;outline:none;resize:vertical;box-sizing:border-box;">{{ old('notes') }}</textarea>
                </div>

                <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:6px;padding:1rem 1.25rem;margin-bottom:1.5rem;">
                    <div style="font-size:0.82rem;font-weight:600;color:#92400e;margin-bottom:0.25rem;">What happens after move-out:</div>
                    <ul style="margin:0;padding-left:1.25rem;font-size:0.82rem;color:#78350f;line-height:1.7;">
                        <li>Unit {{ $unit->unit_number }} will be marked as <strong>Vacant</strong></li>
                        <li>{{ $person?->name ?? 'Occupant' }} will be unlinked from this unit</li>
                        <li>Resident record is kept — billing history is preserved</li>
                    </ul>
                </div>

                <div style="display:flex;gap:0.75rem;">
                    <button type="submit" style="background:#dc2626;color:#fff;border:none;padding:0.7rem 1.5rem;border-radius:6px;font-size:0.9rem;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:0.5rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Confirm Move-Out
                    </button>
                    <a href="{{ route('occupancy.index') }}" style="background:#f1f5f9;color:#374151;padding:0.7rem 1.25rem;border-radius:6px;font-size:0.9rem;font-weight:600;text-decoration:none;">Cancel</a>
                </div>
            </form>
        </div>
    </section>

    {{-- RESIDENT + UNIT SUMMARY --}}
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <section style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">
            <div style="background:#0f172a;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:0.875rem;">
                <div style="width:44px;height:44px;border-radius:50%;background:#334155;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <span style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:700;color:#fff;">{{ strtoupper(substr($person?->name ?? '?', 0, 1)) }}</span>
                </div>
                <div>
                    <div style="font-family:'Sora',sans-serif;font-size:1rem;font-weight:700;color:#fff;">{{ $person?->name ?? 'Occupant' }}</div>
                    <div style="font-size:0.78rem;color:#94a3b8;margin-top:0.15rem;">Current Occupant</div>
                </div>
            </div>
            <div style="padding:1.25rem 1.5rem;">
                <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
                    @if($person?->mobile_number)
                    <tr style="border-bottom:1px solid #f8fafc;">
                        <td style="padding:0.5rem 0;color:#94a3b8;font-weight:500;">Phone</td>
                        <td style="padding:0.5rem 0;color:#0f172a;text-align:right;">{{ $person->mobile_number }}</td>
                    </tr>
                    @endif
                    @if($moveInDate)
                    <tr style="border-bottom:1px solid #f8fafc;">
                        <td style="padding:0.5rem 0;color:#94a3b8;font-weight:500;">Moved In</td>
                        <td style="padding:0.5rem 0;color:#0f172a;text-align:right;">{{ \Carbon\Carbon::parse($moveInDate)->format('d M Y') }}</td>
                    </tr>
                    @php $months = \Carbon\Carbon::parse($moveInDate)->diffInMonths(now()); @endphp
                    <tr style="border-bottom:1px solid #f8fafc;">
                        <td style="padding:0.5rem 0;color:#94a3b8;font-weight:500;">Duration</td>
                        <td style="padding:0.5rem 0;color:#0f172a;font-weight:600;text-align:right;">{{ $months }} months</td>
                    </tr>
                    @endif
                    @if($unit->rent_amount)
                    <tr>
                        <td style="padding:0.5rem 0;color:#94a3b8;font-weight:500;">Monthly</td>
                        <td style="padding:0.5rem 0;color:#0f172a;font-weight:600;text-align:right;">KES {{ number_format($unit->rent_amount,0) }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </section>

        <section style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:1rem 1.25rem;">
            <div style="font-size:0.75rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;">Unit</div>
            <div style="font-family:'Sora',sans-serif;font-size:1.25rem;font-weight:700;color:#0f172a;">{{ $unit->unit_number }}</div>
            <div style="font-size:0.82rem;color:#94a3b8;">{{ $unit->property?->name }}</div>
        </section>
    </div>

</div>
@endsection
