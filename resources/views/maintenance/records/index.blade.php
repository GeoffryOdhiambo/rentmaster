@extends('layouts.app')

@section('title', 'Maintenance Records')
@section('page-breadcrumb', 'Maintenance / Records')
@section('page-title', 'Maintenance Records')
@section('page-subtitle', 'Track all maintenance activities across your properties.')

@section('content')
<section class="card">
    <div class="card-header">
        <div>
            <h2 style="margin:0;">All maintenance records</h2>
            <p class="muted">{{ $records->count() }} record{{ $records->count() === 1 ? '' : 's' }} found.</p>
        </div>
        <div class="action-row">
            <a class="btn btn-primary" href="{{ route('maintenance.records.create') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                Add Maintenance
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ route('maintenance.records.index') }}" style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1rem;">
        <input type="text" name="search" placeholder="Search by issue…" value="{{ request('search') }}" style="flex:1;min-width:200px;">
        <select name="status" style="min-width:160px;">
            <option value="">All statuses</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if (request('search') || request('status'))
            <a href="{{ route('maintenance.records.index') }}" class="btn btn-secondary">Clear</a>
        @endif
    </form>

    @if ($records->isEmpty())
        <p class="empty-state">No maintenance records found.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Issue</th>
                        <th>Property / Unit</th>
                        <th>Date</th>
                        <th>Cost</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($records as $record)
                        <tr>
                            <td data-label="Issue"><strong>{{ $record->issue }}</strong></td>
                            <td data-label="Property / Unit">
                                {{ $record->property?->name ?? '—' }}
                                @if ($record->unit)
                                    <span class="muted"> · {{ $record->unit->unit_number }}</span>
                                @endif
                            </td>
                            <td data-label="Date">{{ $record->date->format('d M Y') }}</td>
                            <td data-label="Cost">{{ $record->cost !== null ? 'KES ' . number_format($record->cost, 2) : '—' }}</td>
                            <td data-label="Status">
                                @php
                                    $badgeClass = match($record->status) {
                                        'completed' => 'status-badge--occupied',
                                        'ongoing'   => 'status-badge--reserved',
                                        default     => 'status-badge--maintenance',
                                    };
                                @endphp
                                <span class="status-badge {{ $badgeClass }}">{{ ucfirst($record->status) }}</span>
                            </td>
                            <td data-label="Actions">
                                <div class="row-actions">
                                    <a class="icon-button" href="{{ route('maintenance.records.show', $record) }}" title="View record">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </a>
                                    <a class="icon-button" href="{{ route('maintenance.records.edit', $record) }}" title="Edit record">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('maintenance.records.destroy', $record) }}" onsubmit="return confirm('Delete this maintenance record?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="icon-button" title="Delete record" style="color:#dc2626;">
                                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6l-1 14H6L5 6"></path>
                                                <path d="M10 11v6"></path><path d="M14 11v6"></path>
                                                <path d="M9 6V4h6v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
