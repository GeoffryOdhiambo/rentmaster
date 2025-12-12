@extends('layouts.app')

@section('title', 'Invoices by month - EstateAdmin')
@section('page-breadcrumb', 'Reports / Invoices')
@section('page-title', 'Invoices by month')
@section('page-subtitle', 'Monitor billed amounts and outstanding balances per month.')

@section('content')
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
