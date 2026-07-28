@extends('layouts.app')

@section('title', 'Billing - RentalMaster')
@section('page-breadcrumb', 'Billing')
@section('page-title', 'Billing')
@section('page-subtitle', 'Select a workspace to view its subscription invoices.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Select workspace</h2>
                <p class="muted" style="margin-top:0.25rem;">Choose a workspace to manage plans and view subscription invoices.</p>
            </div>
            <div>
                <a class="btn btn-secondary" href="{{ route('businesses.index') }}">Back to businesses</a>
            </div>
        </div>

        <div class="table-wrapper" style="margin-top:1rem;">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($businesses as $business)
                        <tr>
                            <td data-label="Name">{{ $business->name }}</td>
                            <td data-label="Slug">{{ $business->slug }}</td>
                            <td data-label="Status">{{ ucfirst($business->status) }}</td>
                            <td data-label="Actions">
                                <form method="POST" action="{{ route('businesses.switch', $business) }}">
                                    @csrf
                                    <input type="hidden" name="redirect_to" value="/billing" />
                                    <button class="btn btn-primary" type="submit">Open billing</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">No workspaces found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
