@extends('layouts.app')

@section('title', 'Invoices by month - EstateAdmin')
@section('page-breadcrumb', 'Reports / Invoices')
@section('page-title', 'Invoices by month')
@section('page-subtitle', 'Monitor billed amounts and outstanding balances per month.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Filters &amp; exports</h2>
                <p class="muted">Filter by dates, category, and service charge. Export to CSV or Excel.</p>
            </div>
        </div>
        <form method="GET" action="{{ route('reports.invoices.monthly') }}" style="display:grid;gap:0.8rem;">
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
                <a class="btn btn-secondary" href="{{ route('reports.invoices.monthly') }}">Clear</a>
                <a class="btn btn-primary" href="{{ route('reports.invoices.monthly.export', array_merge(request()->query(), ['format' => 'xlsx'])) }}">Export XLSX</a>
                <a class="btn btn-secondary" href="{{ route('reports.invoices.monthly.export', array_merge(request()->query(), ['format' => 'csv'])) }}">Export CSV</a>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Monthly totals</h2>
                <p class="muted">Grouped by invoice issue date.</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Invoices</th>
                        <th style="text-align:right;">Total billed</th>
                        <th style="text-align:right;">Outstanding balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($summary as $row)
                        @php
                            [$year, $month] = explode('-', $row->period);
                            $label = \Carbon\Carbon::createFromFormat('Y-m', $row->period)->format('F Y');
                        @endphp
                        <tr>
                            <td data-label="Month">{{ $label }}</td>
                            <td data-label="Invoices">{{ $row->invoice_count }}</td>
                            <td data-label="Total billed" style="text-align:right;">KES {{ number_format($row->total_sum ?? 0, 2) }}</td>
                            <td data-label="Outstanding balance" style="text-align:right;">KES {{ number_format($row->balance_sum ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">No invoices have been issued yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
