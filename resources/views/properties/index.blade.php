@extends('layouts.app')

@section('title', 'Properties - RentalMaster')
@section('page-breadcrumb', 'Property Management / Properties')
@section('page-title', 'Properties')
@section('page-subtitle', 'View and manage all registered estate properties.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Registered properties</h2>
                <p class="muted">{{ $properties->count() }} propert{{ $properties->count() === 1 ? 'y' : 'ies' }} in this workspace.</p>
            </div>
            <div class="action-row">
                <a class="btn btn-primary" href="{{ route('properties.create') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                    Add property
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @if ($properties->isEmpty())
            <p class="empty-state">No properties have been added yet.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Description</th>
                            <th>Units / Plots</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($properties as $property)
                            <tr>
                                <td data-label="Name"><strong>{{ $property->name }}</strong></td>
                                <td data-label="Type">
                                    @if($property->isEstate())
                                        <span style="display:inline-flex;align-items:center;gap:0.3rem;background:#d1fae5;color:#065f46;font-size:0.72rem;font-weight:600;padding:0.2rem 0.6rem;border-radius:999px;">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                            Estate
                                        </span>
                                    @else
                                        <span style="display:inline-flex;align-items:center;gap:0.3rem;background:#dbeafe;color:#1e40af;font-size:0.72rem;font-weight:600;padding:0.2rem 0.6rem;border-radius:999px;">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                            Block
                                        </span>
                                    @endif
                                </td>
                                <td data-label="Location">{{ $property->location ?: '—' }}</td>
                                <td data-label="Description">{{ \Illuminate\Support\Str::limit($property->description ?: '—', 70) }}</td>
                                <td data-label="Units / Plots">{{ $property->units_count }} {{ Str::plural($property->unitLabel(), $property->units_count) }}</td>
                                <td data-label="Actions">
                                    <div class="row-actions">
                                        <a class="icon-button" href="{{ route('properties.edit', $property) }}" title="Edit property" aria-label="Edit {{ $property->name }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                                        </a>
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
