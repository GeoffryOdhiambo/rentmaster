@extends('layouts.app')

@section('title', 'Units - EstateAdmin')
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
                    <div class="panel property-unit-panel">
                        <div class="card-header property-unit-panel__header">
                            <div>
                                <h3 style="margin:0;">{{ $property->name }}</h3>
                                <p class="muted">{{ $property->location ?: 'No location set' }}</p>
                            </div>
                            <div class="unit-summary">
                                <span class="status-badge status-badge--occupied">{{ $property->occupied_units_count }} occupied</span>
                                <span class="status-badge status-badge--vacant">{{ $property->vacant_units_count }} vacant</span>
                                <span class="tag">{{ $property->units_count }} total</span>
                            </div>
                        </div>

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Property</th>
                                        <th>Unit</th>
                                        <th>Type</th>
                                        <th>Rent</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($property->units as $unit)
                                        <tr>
                                            <td data-label="Property">{{ $property->name }}</td>
                                            <td data-label="Unit"><strong>{{ $unit->unit_number }}</strong></td>
                                            <td data-label="Type">{{ $unit->type ?: 'N/A' }}</td>
                                            <td data-label="Rent" class="money-cell">KES {{ number_format($unit->rent_amount, 2) }}</td>
                                            <td data-label="Status">
                                                <span class="status-badge status-badge--{{ $unit->occupancy_status }}">
                                                    {{ $statuses[$unit->occupancy_status] ?? ucfirst($unit->occupancy_status) }}
                                                </span>
                                            </td>
                                            <td data-label="Actions">
                                                <div class="row-actions">
                                                    <a class="icon-button" href="{{ route('units.edit', $unit) }}" title="Edit unit" aria-label="Edit unit {{ $unit->unit_number }}">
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
