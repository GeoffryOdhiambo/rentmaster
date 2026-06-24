@extends('layouts.app')

@section('title', 'Maintenance Record')
@section('page-breadcrumb', 'Maintenance / Records / View')
@section('page-title', 'Maintenance Record')
@section('page-subtitle', 'Full details for this maintenance activity.')

@section('content')
<div style="display:flex;flex-wrap:wrap;gap:1rem;align-items:center;margin-bottom:1rem;">
    <a href="{{ route('maintenance.records.index') }}" class="btn btn-secondary">← Back to Records</a>
    <a href="{{ route('maintenance.records.edit', $record) }}" class="btn btn-primary">Edit Record</a>
    <form method="POST" action="{{ route('maintenance.records.destroy', $record) }}" onsubmit="return confirm('Delete this record?')" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#b91c1c;">Delete Record</button>
    </form>
    <button type="button" class="btn btn-secondary" onclick="window.print()">Print Record</button>
</div>

@if (session('status'))
    <div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="max-width:720px;">
    <h2 style="margin-top:0;">{{ $record->issue }}</h2>

    @php
        $badgeClass = match($record->status) {
            'completed' => 'status-badge--occupied',
            'ongoing'   => 'status-badge--reserved',
            default     => 'status-badge--maintenance',
        };
    @endphp
    <span class="status-badge {{ $badgeClass }}">{{ ucfirst($record->status) }}</span>

    <table style="margin-top:1.5rem;">
        <tbody>
            <tr>
                <td style="font-weight:600;width:160px;">Property</td>
                <td>{{ $record->property?->name ?? '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Unit</td>
                <td>{{ $record->unit?->unit_number ?? '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Date</td>
                <td>{{ $record->date->format('d M Y') }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Cost</td>
                <td>{{ $record->cost !== null ? 'KES ' . number_format($record->cost, 2) : '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Notes</td>
                <td>{{ $record->notes ?: '—' }}</td>
            </tr>
            @if ($record->scheduledService)
            <tr>
                <td style="font-weight:600;">From service</td>
                <td>
                    <a href="{{ route('maintenance.services.show', $record->scheduledService) }}">
                        {{ $record->scheduledService->service_name }}
                    </a>
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</section>

<section class="card" style="max-width:720px;margin-top:1rem;">
    <h3 style="margin-top:0;">Update Status</h3>
    <form method="POST" action="{{ route('maintenance.records.status', $record) }}" style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:flex-end;">
        @csrf @method('PATCH')
        <label style="flex:1;min-width:180px;">
            New status
            <select name="status">
                <option value="pending" {{ $record->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="ongoing" {{ $record->status === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                <option value="completed" {{ $record->status === 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </label>
        <button type="submit" class="btn btn-primary">Update Status</button>
    </form>
</section>
@endsection
