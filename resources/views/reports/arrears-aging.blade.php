@extends('layouts.app')

@section('title', 'Arrears aging - EstateAdmin')
@section('page-breadcrumb', 'Reports / Arrears')
@section('page-title', 'Arrears aging')
@section('page-subtitle', 'See outstanding balances grouped by overdue period.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Filters &amp; exports</h2>
                <p class="muted">Filter by dates, category, and service charge. Export to CSV or Excel.</p>
            </div>
        </div>
        <form method="GET" action="{{ route('reports.arrears.aging') }}" style="display:grid;gap:0.8rem;">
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
                <a class="btn btn-secondary" href="{{ route('reports.arrears.aging') }}">Clear</a>
                <a class="btn btn-primary" href="{{ route('reports.arrears.aging.export', array_merge(request()->query(), ['format' => 'xlsx'])) }}">Export XLSX</a>
                <a class="btn btn-secondary" href="{{ route('reports.arrears.aging.export', array_merge(request()->query(), ['format' => 'csv'])) }}">Export CSV</a>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Aging summary</h2>
                <p class="muted">Balances grouped into overdue buckets.</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Resident</th>
                        <th>Plot</th>
                        <th>Category</th>
                        <th style="text-align:right;">Current</th>
                        <th style="text-align:right;">0 - 30</th>
                        <th style="text-align:right;">31 - 60</th>
                        <th style="text-align:right;">61 - 90</th>
                        <th style="text-align:right;">90+</th>
                        <th style="text-align:right;">Overdue</th>
                        <th style="text-align:right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td data-label="Resident">{{ $row['name'] }}</td>
                            <td data-label="Plot">{{ $row['plot'] }}</td>
                            <td data-label="Category">{{ $row['category'] }}</td>
                            <td data-label="Current" style="text-align:right;">KES {{ number_format($row['current'], 2) }}</td>
                            <td data-label="0 - 30" style="text-align:right;">KES {{ number_format($row['bucket_0_30'], 2) }}</td>
                            <td data-label="31 - 60" style="text-align:right;">KES {{ number_format($row['bucket_31_60'], 2) }}</td>
                            <td data-label="61 - 90" style="text-align:right;">KES {{ number_format($row['bucket_61_90'], 2) }}</td>
                            <td data-label="90+" style="text-align:right;">KES {{ number_format($row['bucket_90_plus'], 2) }}</td>
                            <td data-label="Overdue" style="text-align:right;font-weight:600;color:#b91c1c;">KES {{ number_format($row['overdue_total'], 2) }}</td>
                            <td data-label="Total" style="text-align:right;font-weight:600;">KES {{ number_format($row['balance_total'], 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty-state">No arrears found for the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if (!empty($rows))
                    <tfoot>
                        <tr>
                            <th colspan="3" style="text-align:right;">Totals</th>
                            <th style="text-align:right;">KES {{ number_format($totals['current'] ?? 0, 2) }}</th>
                            <th style="text-align:right;">KES {{ number_format($totals['bucket_0_30'] ?? 0, 2) }}</th>
                            <th style="text-align:right;">KES {{ number_format($totals['bucket_31_60'] ?? 0, 2) }}</th>
                            <th style="text-align:right;">KES {{ number_format($totals['bucket_61_90'] ?? 0, 2) }}</th>
                            <th style="text-align:right;">KES {{ number_format($totals['bucket_90_plus'] ?? 0, 2) }}</th>
                            <th style="text-align:right;">KES {{ number_format($totals['overdue_total'] ?? 0, 2) }}</th>
                            <th style="text-align:right;">KES {{ number_format($totals['balance_total'] ?? 0, 2) }}</th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>
@endsection
