@extends('layouts.app')

@section('title', 'Businesses - RentalMaster')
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
                                <div class="row-actions">
                                    @if ($isActive)
                                        <span class="status-pill status-pill--success">Active</span>
                                    @endif
                                    <a class="icon-button" href="{{ route('businesses.show', $business) }}" title="View workspace" aria-label="View {{ $business->name }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </a>
                                    @unless ($isActive)
                                        <form method="POST" action="{{ route('businesses.switch', $business) }}">
                                            @csrf
                                            <button class="icon-button icon-button--success" type="submit" title="Manage workspace" aria-label="Manage {{ $business->name }}">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 3h6v6"></path><path d="M10 14 21 3"></path><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path></svg>
                                            </button>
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
