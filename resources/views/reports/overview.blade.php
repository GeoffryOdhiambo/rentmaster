@extends('layouts.app')

@section('title', 'Reports - RentalMaster')
@section('page-breadcrumb', 'Home / Reports')
@section('page-title', 'Reports workspace')
@section('page-subtitle', 'Jump into ledger snapshots or invoice insights.')

@section('content')
    <section class="panel">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Choose a report</h2>
                <p class="muted">Financial and billing insights for your estate.</p>
            </div>
        </div>
        <div class="report-card-grid">
            <a class="panel report-card" href="{{ route('reports.financial') }}">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Ledger</p>
                <h3>Financial snapshot</h3>
                <p class="muted">Track receivables, payables, and cash with the ledger-style layout inspired by your Excel workbook.</p>
                <span class="report-card__action"><span class="tag">View ledger</span></span>
            </a>
            <a class="panel report-card" href="{{ route('reports.invoices.monthly') }}">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Billing</p>
                <h3>Invoices by month</h3>
                <p class="muted">See how many invoices were issued each month, the total billed, and the balance still outstanding.</p>
                <span class="report-card__action"><span class="tag">View invoices</span></span>
            </a>
            <a class="panel report-card" href="{{ route('reports.payments.monthly') }}">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Collections</p>
                <h3>Payments by month</h3>
                <p class="muted">Monitor inflows per month and compare collections trends with invoices.</p>
                <span class="report-card__action"><span class="tag">View payments</span></span>
            </a>
            <a class="panel report-card" href="{{ route('reports.residents.statements') }}">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Residents</p>
                <h3>Resident statements</h3>
                <p class="muted">Compare what each household has been billed versus paid, with balances highlighted.</p>
                <span class="report-card__action"><span class="tag">View statements</span></span>
            </a>
            <a class="panel report-card" href="{{ route('reports.arrears.aging') }}">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Arrears</p>
                <h3>Arrears aging</h3>
                <p class="muted">Break down overdue balances into 0–30, 31–60, 61–90, and 90+ buckets.</p>
                <span class="report-card__action"><span class="tag">View aging</span></span>
            </a>
        </div>
    </section>
@endsection
