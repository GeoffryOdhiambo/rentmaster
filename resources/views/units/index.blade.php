@extends('layouts.app')

@section('title', 'Units - RentalMaster')
@section('page-breadcrumb', 'Property Management / Units')
@section('page-title', 'Units')
@section('page-subtitle', 'View units by property and track vacant or occupied homes.')

@php
    $hasPropertyFilter = !empty($selectedPropertyId);
@endphp

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Units register</h2>
                <p class="muted">{{ $units->count() }} unit{{ $units->count() === 1 ? '' : 's' }} {{ $hasPropertyFilter ? 'for the selected property' : 'registered' }}.</p>
            </div>
            <div class="action-row">
                <a class="btn btn-primary" href="{{ route('units.create', $selectedPropertyId ? ['property_id' => $selectedPropertyId] : []) }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                    Add unit
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <form class="filter-row" method="GET" action="{{ route('units.index') }}">
            <label>
                <span>Property</span>
                <select name="property_id" onchange="this.form.submit()">
                    <option value="">All properties</option>
                    @foreach (($propertyOptions ?? collect()) as $property)
                        <option value="{{ $property->id }}" @selected((string) $selectedPropertyId === (string) $property->id)>{{ $property->name }}</option>
                    @endforeach
                </select>
            </label>
            @if ($hasPropertyFilter)
                <a class="btn btn-secondary" href="{{ route('units.index') }}">Clear</a>
            @endif
        </form>

        @if ($units->isEmpty())
            <p class="empty-state">No units have been added{{ $hasPropertyFilter ? ' for this property' : '' }} yet.</p>
        @else
            @foreach ($properties as $property)
                @if ($property->units->isNotEmpty())
                    @php $unitLabel = $property->unitLabel(); @endphp
                    <div class="panel property-unit-panel">
                        <div class="card-header property-unit-panel__header">
                            <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
                                <div>
                                    <h3 style="margin:0;">{{ $property->name }}</h3>
                                    <p class="muted">{{ $property->location ?: 'No location set' }}</p>
                                </div>
                                @if($property->isEstate())
                                    <span style="display:inline-flex;align-items:center;gap:0.3rem;background:#d1fae5;color:#065f46;font-size:0.68rem;font-weight:700;padding:0.18rem 0.55rem;border-radius:999px;letter-spacing:0.04em;">
                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                        ESTATE
                                    </span>
                                @else
                                    <span style="display:inline-flex;align-items:center;gap:0.3rem;background:#dbeafe;color:#1e40af;font-size:0.68rem;font-weight:700;padding:0.18rem 0.55rem;border-radius:999px;letter-spacing:0.04em;">
                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                        BLOCK
                                    </span>
                                @endif
                            </div>
                            <div class="unit-summary">
                                <span class="status-badge status-badge--occupied">{{ $property->occupied_units_count }} occupied</span>
                                <span class="status-badge status-badge--vacant">{{ $property->vacant_units_count }} vacant</span>
                                <span class="tag">{{ $property->units_count }} {{ Str::plural($unitLabel, $property->units_count) }}</span>
                            </div>
                        </div>

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Property</th>
                                        <th>{{ $unitLabel }} No.</th>
                                        <th>Type</th>
                                        <th>{{ $property->isEstate() ? 'Service Charge' : 'Rent' }}</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($property->units as $unit)
                                        <tr>
                                            <td data-label="Property">{{ $property->name }}</td>
                                            <td data-label="{{ $unitLabel }} No."><strong>{{ $unit->unit_number }}</strong></td>
                                            <td data-label="Type">{{ $unit->type ?: '—' }}</td>
                                            <td data-label="Rent" class="money-cell">KES {{ number_format($unit->rent_amount, 2) }}</td>
                                            <td data-label="Status">
                                                <span class="status-badge status-badge--{{ $unit->occupancy_status }}">
                                                    {{ $statuses[$unit->occupancy_status] ?? ucfirst($unit->occupancy_status) }}
                                                </span>
                                            </td>
                                            <td data-label="Actions">
                                                <div class="row-actions">
                                                    <a class="icon-button" href="{{ route('units.edit', $unit) }}" title="Edit {{ $unitLabel }}" aria-label="Edit {{ $unitLabel }} {{ $unit->unit_number }}">
                                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </section>
@endsection

@push('styles')
    <style>
        .filter-row {
            display: flex;
            align-items: end;
            gap: 0.8rem;
            flex-wrap: wrap;
            margin: 1rem 0;
        }

        .filter-row label {
            min-width: min(320px, 100%);
        }

        .property-unit-panel {
            box-shadow: none;
            margin-top: 1rem;
        }

        .property-unit-panel__header {
            padding: 0;
            gap: 1rem;
        }

        .unit-summary {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .money-cell {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        @media (max-width: 700px) {
            .filter-row,
            .filter-row .btn,
            .filter-row label {
                width: 100%;
            }

            .unit-summary {
                justify-content: flex-start;
            }
        }
    </style>
@endpush
