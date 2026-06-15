@extends('layouts.app')

@section('title', 'Properties - EstateAdmin')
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
                            <th>Location</th>
                            <th>Description</th>
                            <th>Units</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($properties as $property)
                            <tr>
                                <td data-label="Name"><strong>{{ $property->name }}</strong></td>
                                <td data-label="Location">{{ $property->location ?: 'N/A' }}</td>
                                <td data-label="Description">{{ \Illuminate\Support\Str::limit($property->description ?: 'N/A', 90) }}</td>
                                <td data-label="Units">{{ $property->units_count }}</td>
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
