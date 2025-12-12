@extends('layouts.app')

@section('title', 'Invoices - EstateAdmin')
@section('page-breadcrumb', 'Invoices / Overview')
@section('page-title', 'Invoices')
@section('page-subtitle', 'Future reminders and receipts will be powered by these drafts.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Drafts & sent invoices</h2>
                <p class="muted">Stay on top of balances and due dates.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('charges.index') }}">Service charges</a>
                <a class="btn btn-primary" href="{{ route('invoices.create') }}">Create invoice</a>
            </div>
        </div>

        @if ($invoices->isEmpty())
            <p class="empty-state">No invoices have been generated yet.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Number</th>
                            <th>Resident</th>
                            <th>Issue date</th>
                            <th>Due date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr>
                                <td data-label="Number"><a href="{{ route('invoices.show', $invoice) }}" style="text-decoration:none;color:#1d4ed8;">{{ $invoice->number }}</a></td>
                                <td data-label="Resident">{{ $invoice->resident->name }}</td>
                                <td data-label="Issue date">{{ optional($invoice->issue_date)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Due date">{{ optional($invoice->due_date)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Status">{{ ucfirst($invoice->status) }}</td>
                                <td data-label="Total">KES {{ number_format($invoice->total, 2) }}</td>
                                <td data-label="Balance">KES {{ number_format($invoice->balance, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
