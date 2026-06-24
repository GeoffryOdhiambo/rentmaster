@extends('layouts.app')

@section('title', 'Patrol Logs')
@section('page-title', 'Patrol Logs')
@section('page-subtitle', 'Track security guard patrol activity')
@section('page-breadcrumb', 'Security / Patrols')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:600;color:#0f172a;margin:0;">Patrol Logs</h2>
        <a href="{{ route('security.patrols.create') }}" class="btn btn-primary" style="display:flex;align-items:center;gap:0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Patrol Log
        </a>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Guard Name</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Property</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Patrol Start</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Patrol End</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Duration</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Route</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patrols as $patrol)
                @php
                    $duration = null;
                    if ($patrol->patrol_start && $patrol->patrol_end) {
                        $duration = \Carbon\Carbon::parse($patrol->patrol_start)->diffInMinutes(\Carbon\Carbon::parse($patrol->patrol_end));
                    }
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td data-label="Guard Name" style="padding:0.9rem 1rem;color:#0f172a;font-weight:500;">{{ $patrol->guard_name }}</td>
                    <td data-label="Property" style="padding:0.9rem 1rem;color:#334155;">{{ $patrol->property->name ?? '—' }}</td>
                    <td data-label="Patrol Start" style="padding:0.9rem 1rem;color:#334155;font-size:0.88rem;">{{ $patrol->patrol_start ? \Carbon\Carbon::parse($patrol->patrol_start)->format('d M Y H:i') : '—' }}</td>
                    <td data-label="Patrol End" style="padding:0.9rem 1rem;color:#334155;font-size:0.88rem;">{{ $patrol->patrol_end ? \Carbon\Carbon::parse($patrol->patrol_end)->format('d M Y H:i') : '—' }}</td>
                    <td data-label="Duration" style="padding:0.9rem 1rem;color:#334155;">{{ $duration !== null ? $duration.' min' : '—' }}</td>
                    <td data-label="Route" style="padding:0.9rem 1rem;color:#334155;">{{ $patrol->route_covered ?? '—' }}</td>
                    <td data-label="Actions" style="padding:0.9rem 1rem;">
                        <div style="display:flex;gap:0.4rem;">
                            <a href="{{ route('security.patrols.show', $patrol) }}" class="icon-button" title="View" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>
                            <a href="{{ route('security.patrols.edit', $patrol) }}" class="icon-button" title="Edit" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                            </a>
                            <form method="POST" action="{{ route('security.patrols.destroy', $patrol) }}" style="display:inline;" onsubmit="return confirm('Delete this patrol log?')">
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
                    <td colspan="7" style="padding:2.5rem;text-align:center;color:#64748b;">No patrol logs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
</section>

@endsection
