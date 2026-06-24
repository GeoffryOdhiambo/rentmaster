@extends('layouts.app')

@section('title', 'Complaints')
@section('page-title', 'Complaints')
@section('page-subtitle', 'Track and manage resident complaints')
@section('page-breadcrumb', 'Complaints')

@section('content')

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;margin-bottom:1.5rem;padding:1.25rem 1.5rem;">
    <form method="GET" action="{{ route('complaints.index') }}" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;">
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:160px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Status</span>
            <select name="status" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All Statuses</option>
                <option value="open" {{ request('status')=='open'?'selected':'' }}>Open</option>
                <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option>
                <option value="resolved" {{ request('status')=='resolved'?'selected':'' }}>Resolved</option>
            </select>
        </label>
        <label style="display:flex;flex-direction:column;gap:0.3rem;min-width:160px;">
            <span style="font-size:0.85rem;color:#64748b;font-weight:500;">Priority</span>
            <select name="priority" style="border-radius:6px;border:1px solid #e2e8f0;padding:0.5rem 0.85rem;font-size:0.95rem;background:#fff;outline:none;">
                <option value="">All Priorities</option>
                <option value="urgent" {{ request('priority')=='urgent'?'selected':'' }}>Urgent</option>
                <option value="high" {{ request('priority')=='high'?'selected':'' }}>High</option>
                <option value="normal" {{ request('priority')=='normal'?'selected':'' }}>Normal</option>
                <option value="low" {{ request('priority')=='low'?'selected':'' }}>Low</option>
            </select>
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('complaints.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</section>

<section class="card" style="border-radius:8px;border:1px solid #e2e8f0;">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:600;color:#0f172a;margin:0;">All Complaints</h2>
        <a href="{{ route('complaints.create') }}" class="btn btn-primary" style="display:flex;align-items:center;gap:0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Complaint
        </a>
    </div>
    <div class="table-wrapper">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Subject</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Type</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Resident</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Property</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Priority</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Status</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Date</th>
                    <th style="padding:0.85rem 1rem;text-align:left;font-size:0.8rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid #e2e8f0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $complaint)
                @php
                    $priorityColors = [
                        'urgent' => ['bg'=>'#fee2e2','color'=>'#991b1b'],
                        'high'   => ['bg'=>'#ffedd5','color'=>'#9a3412'],
                        'normal' => ['bg'=>'#dbeafe','color'=>'#1e40af'],
                        'low'    => ['bg'=>'#f1f5f9','color'=>'#475569'],
                    ];
                    $statusColors = [
                        'open'        => ['bg'=>'#fee2e2','color'=>'#991b1b'],
                        'in_progress' => ['bg'=>'#fef3c7','color'=>'#92400e'],
                        'resolved'    => ['bg'=>'#d1fae5','color'=>'#065f46'],
                    ];
                    $pc = $priorityColors[$complaint->priority] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
                    $sc = $statusColors[$complaint->status] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td data-label="Subject" style="padding:0.9rem 1rem;color:#0f172a;font-weight:500;">{{ $complaint->subject }}</td>
                    <td data-label="Type" style="padding:0.9rem 1rem;color:#334155;text-transform:capitalize;">{{ str_replace('_',' ',$complaint->type) }}</td>
                    <td data-label="Resident" style="padding:0.9rem 1rem;color:#334155;">{{ $complaint->resident->full_name ?? '—' }}</td>
                    <td data-label="Property" style="padding:0.9rem 1rem;color:#334155;">{{ $complaint->property->name ?? '—' }}</td>
                    <td data-label="Priority" style="padding:0.9rem 1rem;">
                        <span style="background:{{ $pc['bg'] }};color:{{ $pc['color'] }};padding:0.25rem 0.65rem;border-radius:999px;font-size:0.78rem;font-weight:600;text-transform:capitalize;">{{ $complaint->priority }}</span>
                    </td>
                    <td data-label="Status" style="padding:0.9rem 1rem;">
                        <span style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};padding:0.25rem 0.65rem;border-radius:999px;font-size:0.78rem;font-weight:600;text-transform:capitalize;">{{ str_replace('_',' ',$complaint->status) }}</span>
                    </td>
                    <td data-label="Date" style="padding:0.9rem 1rem;color:#64748b;font-size:0.88rem;">{{ $complaint->created_at ? $complaint->created_at->format('d M Y') : '—' }}</td>
                    <td data-label="Actions" style="padding:0.9rem 1rem;">
                        <div style="display:flex;gap:0.4rem;">
                            <a href="{{ route('complaints.show', $complaint) }}" class="icon-button" title="View" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>
                            <a href="{{ route('complaints.edit', $complaint) }}" class="icon-button" title="Edit" style="width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                            </a>
                            <form method="POST" action="{{ route('complaints.destroy', $complaint) }}" style="display:inline;" onsubmit="return confirm('Delete this complaint?')">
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
                    <td colspan="8" style="padding:2.5rem;text-align:center;color:#64748b;">No complaints found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
</section>

@endsection
