@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->number)
@section('page-breadcrumb', 'Invoices / Detail')
@section('page-title', 'Invoice ' . $invoice->number)
@section('page-subtitle', 'Issued ' . (optional($invoice->issue_date)->format('d M Y') ?? '-') . ' · Due ' . (optional($invoice->due_date)->format('d M Y') ?? '-'))

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Summary</h2>
                <p class="muted">Bill to {{ $invoice->resident->name }} · Plot {{ $invoice->resident->plot_number ?? 'N/A' }}</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                <span class="tag" style="background:#e0f2fe;color:#0369a1;">{{ ucfirst($invoice->status) }}</span>
                <a class="btn btn-secondary" href="{{ route('invoices.print', $invoice) }}">Print</a>
            </div>
        </div>
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif
        <div style="display:grid;gap:0.8rem;margin-top:1rem;">
            <div><strong>Resident:</strong> {{ $invoice->resident->name }}</div>
            <div class="muted">{{ $invoice->resident->mobile_number ?? 'No mobile listed' }}</div>
            @if ($invoice->notes)
                <div><strong>Notes:</strong> {{ $invoice->notes }}</div>
            @endif
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 style="margin:0;">Line items</h2>
            <span class="tag" style="background:#f1f5f9;color:#475569;">{{ $invoice->items->count() }} items</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Unit price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr>
                            <td data-label="Description">
                                {{ $item->description }}
                                @if ($item->serviceCharge)
                                    <div class="muted">{{ $item->serviceCharge->name }}</div>
                                @endif
                            </td>
                            <td data-label="Quantity">{{ number_format($item->quantity, 2) }}</td>
                            <td data-label="Unit price">KES {{ number_format($item->unit_price, 2) }}</td>
                            <td data-label="Total">KES {{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="totals" style="text-align:right;margin-top:1rem;">
            <div><strong>Total:</strong> KES {{ number_format($invoice->total, 2) }}</div>
            <div class="muted">Balance: KES {{ number_format($invoice->balance, 2) }}</div>
        </div>
    </section>

    <section class="card">
        <h2 style="margin-top:0;">Payments applied</h2>
        @if ($invoice->payments->isEmpty())
            <p class="muted">No payments have been applied yet. Use the payments page to record one.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->payments as $payment)
                            <tr>
                                <td data-label="Date">{{ optional($payment->paid_on)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Reference">{{ $payment->reference ?? $payment->method ?? '-' }}</td>
                                <td data-label="Amount">KES {{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
