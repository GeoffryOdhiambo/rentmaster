@extends('layouts.app')

@section('title', 'Add property - EstateAdmin')
@section('page-breadcrumb', 'Property Management / Properties / Add')
@section('page-title', 'Add property')
@section('page-subtitle', 'Capture the property name, location, and description.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">New property</h2>
                <p class="muted">Create the property first, then add units under it.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('properties.index') }}">Back to properties</a>
        </div>

        <form method="POST" action="{{ route('properties.store') }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf
            <div class="grid">
                <label>
                    <span>Property name</span>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Smart Estate Block A" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Location</span>
                    <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g. Kiambu Road">
                    @error('location') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>
            <label>
                <span>Description</span>
                <textarea name="description" placeholder="Brief notes about the property">{{ old('description') }}</textarea>
                @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('properties.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save property</button>
            </div>
        </form>
    </section>
@endsection
