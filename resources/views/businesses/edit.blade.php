@extends('layouts.app')

@section('title', 'Edit Business - RentalMaster')
@section('page-breadcrumb', 'Admin / Businesses / Edit')
@section('page-title', 'Edit ' . $business->name)
@section('page-subtitle', 'Update workspace details, plan, and status.')

@php
    $statuses = [
        'trial' => 'Trial',
        'active' => 'Active',
        'suspended' => 'Suspended',
    ];
@endphp

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Workspace settings</h2>
                <p class="muted">Changing status affects access for tenant users.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('businesses.show', $business) }}">Back</a>
                @if ($business->status !== 'active')
                    <form method="POST" action="{{ route('businesses.activate', $business) }}" onsubmit="return confirm('Make this business active?');">
                        @csrf
                        <button class="btn btn-secondary" type="submit">Make active</button>
                    </form>
                @endif
            </div>
        </div>

        @if (session('status'))
            <div class="alert" style="margin-top:1rem;">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('businesses.update', $business) }}" style="display:grid;gap:1rem;margin-top:1rem;">
            @csrf
            @method('PUT')

            <div class="grid">
                <label>
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name', $business->name) }}" required>
                    @error('name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Slug</span>
                    <input type="text" name="slug" value="{{ old('slug', $business->slug) }}" required>
                    @error('slug') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid">
                <label>
                    <span>Subdomain (optional)</span>
                    <input type="text" name="subdomain" value="{{ old('subdomain', $business->subdomain) }}" placeholder="e.g. migaagolf">
                    @error('subdomain') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Status</span>
                    <select name="status" required>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $business->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid">
                <label>
                    <span>Trial ends at (optional)</span>
                    <input type="date" name="trial_ends_at" value="{{ old('trial_ends_at', optional($business->trial_ends_at)->toDateString()) }}">
                    @error('trial_ends_at') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Plan</span>
                    <select name="plan_id">
                        <option value="">None</option>
                        @foreach ($plans as $plan)
                            <option value="{{ $plan->id }}" @selected((string) old('plan_id', $business->plan_id) === (string) $plan->id)>
                                {{ $plan->name }} @if(! $plan->is_active) (Inactive) @endif
                            </option>
                        @endforeach
                    </select>
                    @error('plan_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid">
                <label>
                    <span>Contact name</span>
                    <input type="text" name="contact_name" value="{{ old('contact_name', $business->contact_name) }}">
                    @error('contact_name') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email', $business->email) }}">
                    @error('email') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid">
                <label>
                    <span>Phone</span>
                    <input type="text" name="phone" value="{{ old('phone', $business->phone) }}">
                    @error('phone') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <div></div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:0.5rem;">
                <a class="btn btn-secondary" href="{{ route('businesses.show', $business) }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save changes</button>
            </div>
        </form>
    </section>
@endsection

