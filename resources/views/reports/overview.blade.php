@extends('layouts.app')

@section('title', 'Reports - EstateAdmin')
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
        <div class="grid" style="margin-top:1rem;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
            <a class="panel" href="{{ route('reports.financial') }}" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;box-shadow:0 10px 20px rgba(15,23,42,0.05);">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Ledger</p>
                <h3 style="margin:0.4rem 0;">Financial snapshot</h3>
                <p class="muted">Track receivables, payables, and cash with the ledger-style layout inspired by your Excel workbook.</p>
                <span class="tag" style="margin-top:1rem;">View ledger</span>
            </a>
            <a class="panel" href="{{ route('reports.invoices.monthly') }}" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;box-shadow:0 10px 20px rgba(15,23,42,0.05);">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Billing</p>
                <h3 style="margin:0.4rem 0;">Invoices by month</h3>
                <p class="muted">See how many invoices were issued each month, the total billed, and the balance still outstanding.</p>
                <span class="tag" style="margin-top:1rem;">View invoices</span>
            </a>
            <a class="panel" href="{{ route('reports.payments.monthly') }}" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;box-shadow:0 10px 20px rgba(15,23,42,0.05);">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Collections</p>
                <h3 style="margin:0.4rem 0;">Payments by month</h3>
                <p class="muted">Monitor inflows per month and compare collections trends with invoices.</p>
                <span class="tag" style="margin-top:1rem;">View payments</span>
            </a>
            <a class="panel" href="{{ route('reports.residents.statements') }}" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;box-shadow:0 10px 20px rgba(15,23,42,0.05);">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Residents</p>
                <h3 style="margin:0.4rem 0;">Resident statements</h3>
                <p class="muted">Compare what each household has been billed versus paid, with balances highlighted.</p>
                <span class="tag" style="margin-top:1rem;">View statements</span>
            </a>
            <a class="panel" href="{{ route('reports.arrears.aging') }}" style="text-decoration:none;color:inherit;border:1px solid #e2e8f0;box-shadow:0 10px 20px rgba(15,23,42,0.05);">
                <p class="eyebrow" style="margin:0;color:#94a3b8;">Arrears</p>
                <h3 style="margin:0.4rem 0;">Arrears aging</h3>
                <p class="muted">Break down overdue balances into 0–30, 31–60, 61–90, and 90+ buckets.</p>
                <span class="tag" style="margin-top:1rem;">View aging</span>
            </a>
        </div>
    </section>
@endsection
