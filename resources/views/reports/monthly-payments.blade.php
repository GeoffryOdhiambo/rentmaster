@extends('layouts.app')

@section('title', 'Payments by month - EstateAdmin')
@section('page-breadcrumb', 'Reports / Payments')
@section('page-title', 'Payments by month')
@section('page-subtitle', 'Track inflows month over month.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Monthly inflows</h2>
                <p class="muted">Grouped by payment date.</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Payments</th>
                        <th style="text-align:right;">Total received</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($summary as $row)
                        @php
                            $label = $row->period ? \Carbon\Carbon::createFromFormat('Y-m', $row->period)->format('F Y') : 'Unspecified';
                        @endphp
                        <tr>
                            <td data-label="Month">{{ $label }}</td>
                            <td data-label="Payments">{{ $row->payment_count }}</td>
                            <td data-label="Total received" style="text-align:right;">KES {{ number_format($row->total_sum ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">No payments recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
