@extends('layouts.app')

@section('title', 'Onboarding - EstateAdmin')
@section('page-breadcrumb', 'Onboarding / Basics')
@section('page-title', 'Set up your estate')
@section('page-subtitle', 'Answer a few quick questions to get started.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Step 1 of 4</h2>
                <p class="muted">Tell us what kind of estate you manage.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('onboarding.basics.store') }}" enctype="multipart/form-data" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf

            <div class="grid" style="gap:0.75rem;">
                @foreach ($estateTypes as $key => $label)
                    <label class="panel" style="display:flex;gap:0.75rem;align-items:flex-start;cursor:pointer;">
                        <input type="radio" name="estate_type" value="{{ $key }}" @checked(old('estate_type', $business->estate_type) === $key) style="margin-top:0.2rem;">
                        <div>
                            <strong>{{ $label }}</strong>
                            <div class="muted" style="font-size:0.9rem;">We'll tailor defaults for units, members, and payments.</div>
                        </div>
                    </label>
                @endforeach
                @error('estate_type') <div class="muted" style="color:#b91c1c;">{{ $message }}</div> @enderror
            </div>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap:1rem;">
                <label>
                    <span class="muted">Location (optional)</span>
                    <input type="text" name="location" value="{{ old('location', $business->location) }}" placeholder="e.g. Nairobi, Kiambu">
                    @error('location') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span class="muted">Number of units (optional)</span>
                    <input type="number" name="unit_count" value="{{ old('unit_count', $business->unit_count) }}" min="0" placeholder="e.g. 120">
                    @error('unit_count') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <label>
                <span class="muted">Estate logo/photo (optional)</span>
                <input type="file" name="logo" accept="image/*">
                @error('logo') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
            </label>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-top:0.5rem;">
                <button class="btn btn-primary" type="submit">Continue</button>
                <a class="btn btn-secondary" href="{{ route('billing.index') }}">Billing</a>
            </div>
        </form>
    </section>
@endsection

