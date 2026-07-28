@extends('layouts.app')

@section('title', 'M-Pesa Transactions - RentalMaster')
@section('page-breadcrumb', 'Payments / M-Pesa')
@section('page-title', 'M-Pesa transactions')
@section('page-subtitle', 'Review STK and C2B transactions, and query pending STK requests.')

@php
    $currentStatus = is_string($status ?? null) ? $status : '';
    $filters = [
        '' => 'All',
        \App\Models\MpesaTransaction::STATUS_PENDING => 'Pending',
        \App\Models\MpesaTransaction::STATUS_COMPLETED => 'Completed',
        \App\Models\MpesaTransaction::STATUS_FAILED => 'Failed',
    ];
@endphp

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Transaction log</h2>
                <p class="muted">Use “Query STK” for stuck transactions when callbacks never arrive.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                <a class="btn btn-secondary" href="{{ route('payments.index') }}">Payments</a>
                @foreach ($filters as $key => $label)
                    <a class="btn {{ $currentStatus === $key ? 'btn-primary' : 'btn-secondary' }}"
                       href="{{ route('mpesa.transactions.index', $key === '' ? [] : ['status' => $key]) }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @error('stk')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror

        @if ($transactions->isEmpty())
            <p class="empty-state">No M-Pesa transactions found.</p>
        @else
            <div class="panel" style="margin-top:1rem;overflow:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Reference</th>
                            <th>Phone</th>
                            <th>Links</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $tx)
                            <tr>
                                <td data-label="Date">
                                    <a href="{{ route('mpesa.transactions.show', $tx) }}">{{ $tx->created_at?->format('d M Y H:i') ?? '-' }}</a>
                                </td>
                                <td data-label="Type">{{ $tx->transaction_type ?? '-' }}</td>
                                <td data-label="Status">
                                    @if ($tx->status === \App\Models\MpesaTransaction::STATUS_COMPLETED)
                                        <span class="tag" style="background:#ecfdf5;color:#047857;">Completed</span>
                                    @elseif ($tx->status === \App\Models\MpesaTransaction::STATUS_FAILED)
                                        <span class="tag" style="background:#fef2f2;color:#b91c1c;">Failed</span>
                                    @else
                                        <span class="tag" style="background:#fffbeb;color:#b45309;">Pending</span>
                                    @endif
                                </td>
                                <td data-label="Amount">KES {{ number_format($tx->amount, 2) }}</td>
                                <td data-label="Reference">
                                    <div>{{ $tx->trans_id }}</div>
                                    @if ($tx->bill_reference)
                                        <div class="muted">{{ $tx->bill_reference }}</div>
                                    @endif
                                </td>
                                <td data-label="Phone">{{ $tx->phone ?? '-' }}</td>
                                <td data-label="Links">
                                    @if ($tx->payment)
                                        <div class="muted">Payment #{{ $tx->payment->id }}</div>
                                    @endif
                                    @if ($tx->subscriptionPayment)
                                        <div class="muted">Subscription payment #{{ $tx->subscriptionPayment->id }}</div>
                                    @endif
                                </td>
                                <td data-label="Actions" style="text-align:right;white-space:nowrap;">
                                    @if ($tx->status === \App\Models\MpesaTransaction::STATUS_PENDING && $tx->checkout_request_id)
                                        <div class="row-actions">
                                            <form method="POST" action="{{ route('mpesa.transactions.query', $tx) }}">
                                                @csrf
                                                <button class="icon-button" type="submit" title="Query STK" aria-label="Query STK transaction">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 2v6h-6"></path><path d="M3 12a9 9 0 0 1 15-6.7L21 8"></path><path d="M3 22v-6h6"></path><path d="M21 12a9 9 0 0 1-15 6.7L3 16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
