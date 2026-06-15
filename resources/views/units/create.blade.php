@extends('layouts.app')

@section('title', 'Add unit - EstateAdmin')
@section('page-breadcrumb', 'Property Management / Units / Add')
@section('page-title', 'Add unit')
@section('page-subtitle', 'Assign a unit to a property and set its rent and occupancy.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">New unit</h2>
                <p class="muted">Units are attached to properties and can later be assigned to residents.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('units.index') }}">Back to units</a>
        </div>

        @if ($properties->isEmpty())
            <p class="empty-state">Add a property before creating units.</p>
            <div class="form-actions">
                <a class="btn btn-primary" href="{{ route('properties.create') }}">Add property</a>
            </div>
        @else
            <form method="POST" action="{{ route('units.store') }}" style="display:grid;gap:1rem;margin-top:1rem;">
                @csrf
                <div class="grid">
                    <label>
                        <span>Property</span>
                        <select name="property_id" required>
                            <option value="">Select property</option>
                            @foreach ($properties as $property)
                                <option value="{{ $property->id }}" @selected((string) old('property_id', request('property_id')) === (string) $property->id)>{{ $property->name }}</option>
                            @endforeach
                        </select>
                        @error('property_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Unit number</span>
                        <input type="text" name="unit_number" value="{{ old('unit_number') }}" placeholder="e.g. A-101" required>
                        @error('unit_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Type</span>
                        <input type="text" name="type" value="{{ old('type') }}" placeholder="e.g. 2 Bedroom">
                        @error('type') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Rent amount</span>
                        <input type="number" name="rent_amount" value="{{ old('rent_amount', 0) }}" min="0" step="0.01">
                        @error('rent_amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Occupancy status</span>
                        <select name="occupancy_status" required>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(old('occupancy_status', 'vacant') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('occupancy_status') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>
                <div class="form-actions">
                    <a class="btn btn-secondary" href="{{ route('units.index') }}">Cancel</a>
                    <button class="btn btn-primary" type="submit">Save unit</button>
                </div>
            </form>
        @endif
    </section>
@endsection
