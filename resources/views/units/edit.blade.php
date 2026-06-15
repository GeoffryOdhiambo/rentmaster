@extends('layouts.app')

@section('title', 'Edit unit - EstateAdmin')
@section('page-breadcrumb', 'Property Management / Units / Edit')
@section('page-title', 'Edit unit')
@section('page-subtitle', 'Update unit assignment, rent details, and occupancy status.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Unit {{ $unit->unit_number }}</h2>
                <p class="muted">{{ $unit->property?->name ?? 'No property assigned' }}</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('units.index') }}">Back to units</a>
        </div>

        <form method="POST" action="{{ route('units.update', $unit) }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf
            @method('PUT')
            <div class="grid">
                <label>
                    <span>Property</span>
                    <select name="property_id" required>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}" @selected((string) old('property_id', $unit->property_id) === (string) $property->id)>{{ $property->name }}</option>
                        @endforeach
                    </select>
                    @error('property_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Unit number</span>
                    <input type="text" name="unit_number" value="{{ old('unit_number', $unit->unit_number) }}" required>
                    @error('unit_number') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Type</span>
                    <input type="text" name="type" value="{{ old('type', $unit->type) }}">
                    @error('type') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Rent amount</span>
                    <input type="number" name="rent_amount" value="{{ old('rent_amount', $unit->rent_amount) }}" min="0" step="0.01">
                    @error('rent_amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Occupancy status</span>
                    <select name="occupancy_status" required>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('occupancy_status', $unit->occupancy_status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('occupancy_status') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('units.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save changes</button>
            </div>
        </form>
    </section>
@endsection
