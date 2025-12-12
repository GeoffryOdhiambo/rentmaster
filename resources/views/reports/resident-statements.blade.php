@extends('layouts.app')

@section('title', 'Resident statements - EstateAdmin')
@section('page-breadcrumb', 'Reports / Residents')
@section('page-title', 'Resident statements')
@section('page-subtitle', 'One place to compare what every household has been billed versus paid.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Ledger summary</h2>
                <p class="muted">Each row shows total invoices, payments, and balance per resident.</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Plot</th>
                        <th>Category</th>
                        <th style="text-align:right;">Invoiced</th>
                        <th style="text-align:right;">Paid</th>
                        <th style="text-align:right;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($residents as $resident)
                        <tr>
                            <td data-label="No.">{{ $loop->iteration }}</td>
                            <td data-label="Name">{{ $resident->name }}</td>
                            <td data-label="Plot">{{ $resident->plot_number ?? 'N/A' }}</td>
                            <td data-label="Category">{{ $resident->category->name ?? 'Uncategorized' }}</td>
                            <td data-label="Invoiced" style="text-align:right;">KES {{ number_format($resident->invoices_total, 2) }}</td>
                            <td data-label="Paid" style="text-align:right;">KES {{ number_format($resident->payments_total, 2) }}</td>
                            <td data-label="Balance" style="text-align:right;font-weight:600;color:{{ $resident->balance_total > 0 ? '#b91c1c' : '#047857' }};">
                                KES {{ number_format($resident->balance_total, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">No residents have balances to report yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
