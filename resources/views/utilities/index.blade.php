@extends('layouts.app')

@section('title', 'Utility Readings')
@section('page-title', 'Utility Readings')
@section('page-subtitle', 'Track water, electricity and gas usage')
@section('page-breadcrumb', 'Utilities')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-bottom:1.5rem;">
    <section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.25rem 1.5rem;">
        <div style="font-size:0.78rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;">Unbilled Total</div>
        <div style="font-family:'Sora',sans-serif;font-size:1.75rem;font-weight:700;color:#0f172a;">KES {{ number_format($unbilledTotal ?? 0, 2) }}</div>
    </section>
    <section class="card" style="border-radius:8px;border:1px solid #e2e8f0;padding:1.25rem 1.5rem;">
        <div style="font-size:0.78rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;">Unbilled Readings</div>
        <div style="font-family:'Sora',sans-serif;font-size:2rem;font-weight:700;color:#f0b429;">{{ $unbilledCount ?? 0 }}</div>
    </section>
</div>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;margin-bottom:1.5rem;padding:1.25rem 1.5rem;">
    <form method="GET" action="{{ route('utilities.index') }}" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;">
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:160px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Utility Type</span>
            <select name="type" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All Types</option>
                <option value="water" {{ request('type')=='water'?'selected':'' }}>Water</option>
                <option value="electricity" {{ request('type')=='electricity'?'selected':'' }}>Electricity</option>
                <option value="gas" {{ request('type')=='gas'?'selected':'' }}>Gas</option>
            </select>
        </label>
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:160px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Billed Status</span>
            <select name="billed" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All</option>
                <option value="0" {{ request('billed')==='0'?'selected':'' }}>Unbilled</option>
                <option value="1" {{ request('billed')==='1'?'selected':'' }}>Billed</option>
            </select>
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('utilities.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</section>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:600;color:#0f172a;margin:0;">Utility Readings</h2>
        <a href="{{ route('utilities.create') }}" class="btn btn-primary" style="display:flex;align-items:center;gap:0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Reading
        </a>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Unit</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Property</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Type</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Previous</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Current</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Consumed</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Rate</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Amount</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Date</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Billed</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($readings as $reading)
                @php
                    $typeColors = [
                        'water'       => ['bg'=>'#dbeafe','color'=>'#1e40af'],
                        'electricity' => ['bg'=>'#fef3c7','color'=>'#92400e'],
                        'gas'         => ['bg'=>'#d1fae5','color'=>'#065f46'],
                    ];
                    $tc = $typeColors[$reading->utility_type] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
                    $consumed = ($reading->current_reading ?? 0) - ($reading->previous_reading ?? 0);
                    $amount = $consumed * ($reading->rate_per_unit ?? 0);
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td data-label="Unit" style="padding:0.9rem 1rem;color:#0f172a;font-weight:500;">{{ $reading->unit->unit_number ?? '—' }}</td>
                    <td data-label="Property" style="padding:0.9rem 1rem;color:#334155;">{{ $reading->unit->property->name ?? '—' }}</td>
                    <td data-label="Type" style="padding:0.9rem 1rem;">
                        <span style="background:{{ $tc['bg'] }};color:{{ $tc['color'] }};padding:0.25rem 0.65rem;border-radius:999px;font-size:0.78rem;font-weight:600;text-transform:capitalize;">{{ $reading->utility_type }}</span>
                    </td>
                    <td data-label="Previous" style="padding:0.9rem 1rem;color:#334155;">{{ number_format($reading->previous_reading, 2) }}</td>
                    <td data-label="Current" style="padding:0.9rem 1rem;color:#334155;">{{ number_format($reading->current_reading, 2) }}</td>
                    <td data-label="Consumed" style="padding:0.9rem 1rem;color:#334155;">{{ number_format($consumed, 2) }}</td>
                    <td data-label="Rate" style="padding:0.9rem 1rem;color:#334155;">{{ number_format($reading->rate_per_unit ?? 0, 2) }}</td>
                    <td data-label="Amount" style="padding:0.9rem 1rem;color:#0f172a;font-weight:600;">KES {{ number_format($amount, 2) }}</td>
                    <td data-label="Date" style="padding:0.9rem 1rem;color:#334155;font-size:0.88rem;">{{ $reading->reading_date ? \Carbon\Carbon::parse($reading->reading_date)->format('d M Y') : '—' }}</td>
                    <td data-label="Billed" style="padding:0.9rem 1rem;">
                        @if($reading->is_billed)
                            <span style="background:#d1fae5;color:#065f46;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.75rem;font-weight:600;">Yes</span>
                        @else
                            <span style="background:#fef3c7;color:#92400e;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.75rem;font-weight:600;">No</span>
                        @endif
                    </td>
                    <td data-label="Actions" style="padding:0.9rem 1rem;">
                        <div style="display:flex;gap:0.4rem;">
                            <a href="{{ route('utilities.show', $reading) }}" class="icon-button" title="View" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>
                            <a href="{{ route('utilities.edit', $reading) }}" class="icon-button" title="Edit" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                            </a>
                            <form method="POST" action="{{ route('utilities.destroy', $reading) }}" style="display:inline;" onsubmit="return confirm('Delete this reading?')">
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
                    <td colspan="11" style="padding:2.5rem;text-align:center;color:#64748b;">No readings found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
</section>

@endsection
