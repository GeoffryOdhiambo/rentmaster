@extends('layouts.app')

@section('title', 'Businesses - EstateAdmin')
@section('page-breadcrumb', 'Admin / Businesses')
@section('page-title', 'Manage businesses')
@section('page-subtitle', 'Choose a workspace to manage residents, charges, and payments.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Available workspaces</h2>
                <p class="muted">{{ $businesses->count() }} estate{{ $businesses->count() === 1 ? '' : 's' }} onboarded</p>
            </div>
            <div>
                <a class="btn btn-secondary" href="{{ route('system.options.index') }}">System options</a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert">
                {{ session('status') }}
            </div>
        @endif

        <div class="table-wrapper" style="margin-top:1rem;">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Trial ends</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($businesses as $business)
                        @php
                            $isActive = $activeBusinessId === $business->id;
                        @endphp
                        <tr style="{{ $isActive ? 'background:#f0fdf4;' : '' }}">
                            <td data-label="Name">{{ $business->name }}</td>
                            <td data-label="Slug">{{ $business->slug }}</td>
                            <td data-label="Contact">{{ $business->contact_name }}</td>
                            <td data-label="Email">{{ $business->email }}</td>
                            <td data-label="Status">{{ ucfirst($business->status) }}</td>
                            <td data-label="Trial ends">{{ optional($business->trial_ends_at)->format('M j, Y') ?? 'N/A' }}</td>
                            <td data-label="Actions">
                                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                                    @if ($isActive)
                                        <span class="status-pill status-pill--success">Active</span>
                                    @endif
                                    <a class="btn btn-secondary" href="{{ route('businesses.show', $business) }}">View</a>
                                    @unless ($isActive)
                                        <form method="POST" action="{{ route('businesses.switch', $business) }}">
                                            @csrf
                                            <button class="btn btn-primary" type="submit">Manage</button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">No businesses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
