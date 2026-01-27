@extends('layouts.app')

@section('title', 'Resident statements - EstateAdmin')
@section('page-breadcrumb', 'Reports / Residents')
@section('page-title', 'Resident statements')
@section('page-subtitle', 'One place to compare what every household has been billed versus paid.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Filters &amp; exports</h2>
                <p class="muted">Filter by dates, category, and service charge. Export to CSV or Excel.</p>
            </div>
        </div>
        <form method="GET" action="{{ route('reports.residents.statements') }}" style="display:grid;gap:0.8rem;">
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                <label>
                    <span>Start date</span>
                    <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}">
                </label>
                <label>
                    <span>End date</span>
                    <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}">
                </label>
                <label>
                    <span>Service charge</span>
                    <select name="service_charge_id">
                        <option value="">All charges</option>
                        @foreach ($charges as $charge)
                            <option value="{{ $charge->id }}" @selected((string) ($filters['service_charge_id'] ?? '') === (string) $charge->id)>{{ $charge->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span>Resident category</span>
                    <select name="category_id">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;">
                <label style="display:flex;gap:0.5rem;align-items:center;">
                    <input type="checkbox" name="overdue_only" value="1" @checked(!empty($filters['overdue_only']))>
                    <span>Only overdue</span>
                </label>
                <button class="btn btn-secondary" type="submit">Apply filters</button>
                <a class="btn btn-secondary" href="{{ route('reports.residents.statements') }}">Clear</a>
                <a class="btn btn-primary" href="{{ route('reports.residents.statements.export', array_merge(request()->query(), ['format' => 'xlsx'])) }}">Export XLSX</a>
                <a class="btn btn-secondary" href="{{ route('reports.residents.statements.export', array_merge(request()->query(), ['format' => 'csv'])) }}">Export CSV</a>
            </div>
        </form>
    </section>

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
