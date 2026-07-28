@extends('layouts.app')

@section('title', 'Business - RentalMaster')
@section('page-breadcrumb', 'Admin / Businesses / View')
@section('page-title', $business->name)
@section('page-subtitle', 'Workspace details and quick actions.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Workspace overview</h2>
                <p class="muted" style="margin-top:0.25rem;">
                    Status: <strong>{{ ucfirst($business->status) }}</strong>
                    @if ($business->trial_ends_at)
                        &middot; Trial ends {{ $business->trial_ends_at->format('M j, Y') }}
                    @endif
                </p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('businesses.index') }}">Back</a>
                <a class="btn btn-secondary" href="{{ route('businesses.edit', $business) }}">Edit</a>
                <form method="POST" action="{{ route('businesses.switch', $business) }}">
                    @csrf
                    <input type="hidden" name="redirect_to" value="/dashboard" />
                    <button class="btn btn-secondary" type="submit" formtarget="_blank">Open workspace</button>
                </form>
                @if ($business->status !== 'active')
                    <form method="POST" action="{{ route('businesses.activate', $business) }}" onsubmit="return confirm('Make this business active?');">
                        @csrf
                        <button class="btn btn-secondary" type="submit">Make active</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('businesses.switch', $business) }}">
                    @csrf
                    <button class="btn btn-primary" type="submit">Manage</button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="alert" style="margin-top:1rem;">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid" style="margin-top:1.25rem;gap:1.25rem;">
            <div class="panel">
                <h3 style="margin-top:0;">Details</h3>
                <table>
                    <tbody>
                        <tr><th>Name</th><td>{{ $business->name }}</td></tr>
                        <tr><th>Slug</th><td>{{ $business->slug }}</td></tr>
                        <tr><th>Subdomain</th><td>{{ $business->subdomain ?? '-' }}</td></tr>
                        <tr><th>Email</th><td>{{ $business->email ?? '-' }}</td></tr>
                        <tr><th>Phone</th><td>{{ $business->phone ?? '-' }}</td></tr>
                        <tr><th>Contact</th><td>{{ $business->contact_name ?? '-' }}</td></tr>
                        <tr><th>Plan</th><td>{{ $business->plan?->name ?? 'None' }}</td></tr>
                        <tr><th>Created</th><td>{{ optional($business->created_at)->format('M j, Y H:i') ?? '-' }}</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="panel">
                <h3 style="margin-top:0;">Usage</h3>
                <div class="grid" style="gap:0.75rem;">
                    <div class="card" style="padding:0.9rem;">
                        <div class="muted">Users</div>
                        <div style="font-size:1.6rem;font-weight:800;">{{ $counts['users'] ?? 0 }}</div>
                    </div>
                    <div class="card" style="padding:0.9rem;">
                        <div class="muted">Residents</div>
                        <div style="font-size:1.6rem;font-weight:800;">{{ $counts['residents'] ?? 0 }}</div>
                    </div>
                    <div class="card" style="padding:0.9rem;">
                        <div class="muted">Service charges</div>
                        <div style="font-size:1.6rem;font-weight:800;">{{ $counts['charges'] ?? 0 }}</div>
                    </div>
                    <div class="card" style="padding:0.9rem;">
                        <div class="muted">Invoices</div>
                        <div style="font-size:1.6rem;font-weight:800;">{{ $counts['invoices'] ?? 0 }}</div>
                    </div>
                    <div class="card" style="padding:0.9rem;">
                        <div class="muted">Payments</div>
                        <div style="font-size:1.6rem;font-weight:800;">{{ $counts['payments'] ?? 0 }}</div>
                    </div>
                    <div class="card" style="padding:0.9rem;">
                        <div class="muted">Subscription invoices</div>
                        <div style="font-size:1.6rem;font-weight:800;">{{ $counts['subscription_invoices'] ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="panel" style="grid-column: 1 / -1;">
                <h3 style="margin-top:0;">Recent users</h3>
                @if ($recentUsers->isEmpty())
                    <p class="muted">No users found for this workspace.</p>
                @else
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentUsers as $user)
                                    <tr>
                                        <td data-label="Email">{{ $user->email }}</td>
                                        <td data-label="Role">{{ ucfirst((string) ($user->role ?? '')) }}</td>
                                        <td data-label="Joined">{{ optional($user->created_at)->format('M j, Y') ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="panel" style="grid-column: 1 / -1;">
                <h3 style="margin-top:0;">Latest subscription invoice</h3>
                @if (! $latestSubscriptionInvoice)
                    <p class="muted">No subscription invoices found.</p>
                @else
                    <table>
                        <tbody>
                            <tr><th>Number</th><td>{{ $latestSubscriptionInvoice->number }}</td></tr>
                            <tr><th>Status</th><td>{{ strtoupper($latestSubscriptionInvoice->status) }}</td></tr>
                            <tr><th>Amount</th><td>KES {{ number_format((float) $latestSubscriptionInvoice->amount, 2) }}</td></tr>
                            <tr><th>Balance</th><td>KES {{ number_format((float) $latestSubscriptionInvoice->balance, 2) }}</td></tr>
                            <tr><th>Issued</th><td>{{ optional($latestSubscriptionInvoice->issued_on)->format('M j, Y') ?? '-' }}</td></tr>
                            <tr><th>Due</th><td>{{ optional($latestSubscriptionInvoice->due_on)->format('M j, Y') ?? '-' }}</td></tr>
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </section>
@endsection
