@extends('layouts.app')

@section('title', 'Edit property - EstateAdmin')
@section('page-breadcrumb', 'Property Management / Properties / Edit')
@section('page-title', 'Edit property')
@section('page-subtitle', 'Update property details and keep unit records organized.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">{{ $property->name }}</h2>
                <p class="muted">Edit the property name, location, and description.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('properties.index') }}">Back to properties</a>
        </div>

        <form method="POST" action="{{ route('properties.update', $property) }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf
            @method('PUT')
            <div class="grid">
                <label>
                    <span>Property name</span>
                    <input type="text" name="name" value="{{ old('name', $property->name) }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Location</span>
                    <input type="text" name="location" value="{{ old('location', $property->location) }}">
                    @error('location') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>
            <label>
                <span>Description</span>
                <textarea name="description">{{ old('description', $property->description) }}</textarea>
                @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('properties.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save changes</button>
            </div>
        </form>
    </section>
@endsection
