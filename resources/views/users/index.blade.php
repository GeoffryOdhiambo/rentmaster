@extends('layouts.app')

@section('title', 'Manage business users - EstateAdmin')
@section('page-breadcrumb', 'Workspace / Users')
@section('page-title', 'Manage business users')
@section('page-subtitle', 'Invite teammates to help with collections, service charges, or accounting.')

@section('content')
    @php
        $workspace = $currentBusiness ?? auth()->user()?->business;
        $owner = auth()->user();
    @endphp

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Seats overview</p>
                <h2 style="margin: 0;">Team seats</h2>
                <p class="muted">
                    Every user is scoped to {{ $workspace->name ?? 'this workspace' }}. Assign roles once invites are available.
                </p>
            </div>
            <button class="btn btn-primary" disabled>Invite teammate</button>
        </div>
        <div class="alert">
            Role-based invites are coming soon. Meanwhile, use the primary owner credentials ({{ $owner->email ?? 'N/A' }}) to
            manage the estate.
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>ROLE</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Name">{{ $owner->name ?? 'Owner' }}</td>
                        <td data-label="Email">{{ $owner->email ?? 'N/A' }}</td>
                        <td data-label="Role">Owner</td>
                        <td data-label="Status">
                            <span class="status-pill status-pill--success">Active</span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <p class="muted" style="margin: 0;">Additional teammates will appear here after the invite flow ships.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
