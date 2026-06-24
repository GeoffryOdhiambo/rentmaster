@extends('layouts.app')

@section('title', 'Scheduled Service')
@section('page-breadcrumb', 'Maintenance / Scheduled Services / View')
@section('page-title', 'Scheduled Service')
@section('page-subtitle', 'Full details for this scheduled maintenance.')

@section('content')
<div style="display:flex;flex-wrap:wrap;gap:1rem;align-items:center;margin-bottom:1rem;">
    <a href="{{ route('maintenance.services.index') }}" class="btn btn-secondary">← Back to Services</a>
    <a href="{{ route('maintenance.services.edit', $service) }}" class="btn btn-primary">Edit Service</a>
    @unless ($service->is_completed)
    <form method="POST" action="{{ route('maintenance.services.complete', $service) }}" onsubmit="return confirm('Mark as completed? A maintenance record will be created automatically.')" style="display:inline;">
        @csrf
        <button type="submit" class="btn" style="background:#dcfce7;color:#166534;">Mark as Completed</button>
    </form>
    @endunless
    <form method="POST" action="{{ route('maintenance.services.destroy', $service) }}" onsubmit="return confirm('Delete this scheduled service?')" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit" class="btn" style="background:#fee2e2;color:#b91c1c;">Delete Service</button>
    </form>
</div>

@if (session('status'))
    <div class="alert">{{ session('status') }}</div>
@endif

<section class="card" style="max-width:720px;">
    <h2 style="margin-top:0;">{{ $service->service_name }}</h2>

    @php
        $dueStatus = $service->dueDateStatus();
        $dotColor = match($dueStatus) {
            'overdue'   => '#dc2626',
            'due_soon'  => '#d97706',
            'completed' => '#94a3b8',
            default     => '#16a34a',
        };
        $dueLabel = match($dueStatus) {
            'overdue'   => 'Overdue',
            'due_soon'  => 'Due within 7 days',
            'completed' => 'Completed',
            default     => 'Upcoming',
        };
        $freqLabels = [
            'one_time'  => 'One Time',
            'weekly'    => 'Weekly',
            'monthly'   => 'Monthly',
            'quarterly' => 'Quarterly',
            'yearly'    => 'Yearly',
        ];
    @endphp

    <span style="display:inline-flex;align-items:center;gap:0.4rem;font-weight:600;font-size:0.9rem;">
        <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $dotColor }};"></span>
        {{ $dueLabel }}
    </span>

    <table style="margin-top:1.5rem;">
        <tbody>
            <tr>
                <td style="font-weight:600;width:180px;">Property</td>
                <td>{{ $service->property?->name ?? '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Unit</td>
                <td>{{ $service->unit?->unit_number ?? '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Frequency</td>
                <td>{{ $freqLabels[$service->frequency] ?? $service->frequency }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Next Service Date</td>
                <td>{{ $service->next_service_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Estimated Cost</td>
                <td>{{ $service->estimated_cost !== null ? 'KES ' . number_format($service->estimated_cost, 2) : '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Description</td>
                <td>{{ $service->description ?: '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:600;">Notes</td>
                <td>{{ $service->notes ?: '—' }}</td>
            </tr>
        </tbody>
    </table>
</section>
@endsection
