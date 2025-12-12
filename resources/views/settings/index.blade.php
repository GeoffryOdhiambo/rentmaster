@extends('layouts.app')

@section('title', 'Workspace settings • EstateAdmin')
@section('page-breadcrumb', 'Workspace / Settings')
@section('page-title', 'Workspace settings')
@section('page-subtitle', 'Keep your workspace profile and ownership details up to date.')

@section('content')
    @php
        $workspace = $currentBusiness ?? auth()->user()?->business;
        $owner = auth()->user();
    @endphp

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Workspace profile</p>
                <h2 style="margin: 0;">{{ $workspace->name ?? 'Workspace not set' }}</h2>
                <p class="muted">Review the public details that appear on invoices, notices, and invites.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Back to dashboard</a>
        </div>
        <div class="grid" style="margin-top: 1.5rem;">
            <div>
                <label>
                    Workspace name
                    <input type="text" value="{{ $workspace->name ?? 'Not provided' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Workspace slug
                    <input type="text" value="{{ $workspace->slug ?? 'Not generated yet' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Contact email
                    <input type="text" value="{{ $owner->email ?? 'N/A' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Billing phone
                    <input type="text" value="{{ $owner->phone ?? 'Add a phone when editing profile' }}" disabled>
                </label>
            </div>
        </div>
        <p class="muted" style="margin-top: 1rem;">
            Editing from the UI is coming soon. Reach out to support to update ownership or billing contacts.
        </p>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Ownership</p>
                <h3 style="margin: 0;">Account owner</h3>
                <p class="muted">These credentials have access to every estate inside this workspace.</p>
            </div>
            <span class="status-pill status-pill--success">Primary</span>
        </div>
        <div class="grid" style="margin-top: 1.2rem;">
            <div>
                <label>
                    Admin name
                    <input type="text" value="{{ $owner->name ?? 'Not set' }}" disabled>
                </label>
            </div>
            <div>
                <label>
                    Admin email
                    <input type="text" value="{{ $owner->email ?? 'N/A' }}" disabled>
                </label>
            </div>
        </div>
    </section>

    <section class="panel" style="border-color: #fee2e2; background: #fff7f7;">
        <div class="card-header">
            <div>
                <p class="eyebrow" style="color: #f87171;">Danger zone</p>
                <h3 style="margin: 0;">Close workspace</h3>
                <p class="muted">Temporarily disable resident access while keeping billing data intact.</p>
            </div>
            <button class="btn btn-primary" style="background: #ef4444; border: none;" disabled>Disable workspace</button>
        </div>
        <p class="muted" style="margin-top: 1rem;">
            Contact EstateAdmin support for permanent deletions. This safeguard protects invoice and payment history tied to
            your residents.
        </p>
    </section>
@endsection
