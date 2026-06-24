@extends('layouts.app')

@section('title', 'Scheduled Services')
@section('page-breadcrumb', 'Maintenance / Scheduled Services')
@section('page-title', 'Scheduled Services')
@section('page-subtitle', 'Plan and track future maintenance activities.')

@push('styles')
<style>
    .due-indicator { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:0.4rem; flex-shrink:0; }
    .due-upcoming  { background:#16a34a; }
    .due-soon      { background:#d97706; }
    .due-overdue   { background:#dc2626; }
    .due-completed { background:#94a3b8; }
</style>
@endpush

@section('content')
<section class="card">
    <div class="card-header">
        <div>
            <h2 style="margin:0;">All scheduled services</h2>
            <p class="muted">{{ $services->count() }} service{{ $services->count() === 1 ? '' : 's' }} scheduled.</p>
        </div>
        <div class="action-row">
            <a class="btn btn-primary" href="{{ route('maintenance.services.create') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                Add Scheduled Service
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:1rem;font-size:0.83rem;color:#475569;align-items:center;">
        <span><span class="due-indicator due-upcoming" style="display:inline-block;"></span>Upcoming</span>
        <span><span class="due-indicator due-soon" style="display:inline-block;"></span>Due within 7 days</span>
        <span><span class="due-indicator due-overdue" style="display:inline-block;"></span>Overdue</span>
        <span><span class="due-indicator due-completed" style="display:inline-block;"></span>Completed</span>
    </div>

    @if ($services->isEmpty())
        <p class="empty-state">No scheduled services yet.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Property / Unit</th>
                        <th>Frequency</th>
                        <th>Next Date</th>
                        <th>Est. Cost</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        @php
                            $dueStatus = $service->dueDateStatus();
                            $indicatorClass = match($dueStatus) {
                                'overdue'   => 'due-overdue',
                                'due_soon'  => 'due-soon',
                                'completed' => 'due-completed',
                                default     => 'due-upcoming',
                            };
                            $label = match($dueStatus) {
                                'overdue'   => 'Overdue',
                                'due_soon'  => 'Due soon',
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
                        <tr>
                            <td data-label="Service"><strong>{{ $service->service_name }}</strong></td>
                            <td data-label="Property / Unit">
                                {{ $service->property?->name ?? '—' }}
                                @if ($service->unit)
                                    <span class="muted"> · {{ $service->unit->unit_number }}</span>
                                @endif
                            </td>
                            <td data-label="Frequency">{{ $freqLabels[$service->frequency] ?? $service->frequency }}</td>
                            <td data-label="Next Date">{{ $service->next_service_date->format('d M Y') }}</td>
                            <td data-label="Est. Cost">{{ $service->estimated_cost !== null ? 'KES ' . number_format($service->estimated_cost, 2) : '—' }}</td>
                            <td data-label="Status">
                                <span style="display:inline-flex;align-items:center;">
                                    <span class="due-indicator {{ $indicatorClass }}"></span>
                                    {{ $label }}
                                </span>
                            </td>
                            <td data-label="Actions">
                                <div class="row-actions">
                                    <a class="icon-button" href="{{ route('maintenance.services.show', $service) }}" title="View">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </a>
                                    <a class="icon-button" href="{{ route('maintenance.services.edit', $service) }}" title="Edit">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                        </svg>
                                    </a>
                                    @unless ($service->is_completed)
                                    <form method="POST" action="{{ route('maintenance.services.complete', $service) }}" onsubmit="return confirm('Mark as completed and create a maintenance record?')">
                                        @csrf
                                        <button type="submit" class="icon-button icon-button--success" title="Mark complete">
                                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </button>
                                    </form>
                                    @endunless
                                    <form method="POST" action="{{ route('maintenance.services.destroy', $service) }}" onsubmit="return confirm('Delete this scheduled service?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="icon-button" title="Delete" style="color:#dc2626;">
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
