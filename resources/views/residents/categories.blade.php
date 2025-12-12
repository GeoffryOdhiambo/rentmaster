@extends('layouts.app')

@section('title', 'Resident categories - EstateAdmin')
@section('page-breadcrumb', 'Residents / Categories')
@section('page-title', 'Resident categories')
@section('page-subtitle', 'Group households for reporting, billing, or notices.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Charge groups</h2>
                <p class="muted">Organize residents by status, location, or ownership.</p>
            </div>
        </div>
        <div class="grid" style="margin-top:1.5rem;">
            <div class="panel">
                <form method="POST" action="{{ route('resident-categories.store') }}" style="display:grid;gap:1rem;">
                    @csrf
                    <label>
                        <span>Name</span>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                        @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Description</span>
                        <textarea name="description" placeholder="Optional short note">{{ old('description') }}</textarea>
                        @error('description') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Color tag</span>
                        <input type="text" name="color" value="{{ old('color') }}" placeholder="#10b981 or blue">
                        @error('color') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <button class="btn btn-primary" type="submit">Create category</button>
                </form>
            </div>
            <div class="panel">
                <h3 style="margin-top:0;">Existing categories</h3>
                @if (session('status'))
                    <div class="alert">{{ session('status') }}</div>
                @endif
                @if ($categories->isEmpty())
                    <p class="muted">No categories yet. Create your first one to get started.</p>
                @else
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Color</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td data-label="Name">{{ $category->name }}</td>
                                        <td data-label="Description">{{ $category->description ?? '—' }}</td>
                                        <td data-label="Color">
                                            @if ($category->color)
                                                <span class="status-pill" style="background: {{ $category->color }}20; color: {{ $category->color }};">
                                                    {{ $category->color }}
                                                </span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
