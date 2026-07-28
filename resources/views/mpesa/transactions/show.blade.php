@extends('layouts.app')

@section('title', 'M-Pesa Transaction - RentalMaster')
@section('page-breadcrumb', 'Payments / M-Pesa / Transaction')
@section('page-title', 'M-Pesa transaction')
@section('page-subtitle', 'Inspect payloads, statuses, and links to payments.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">{{ $transaction->trans_id }}</h2>
                <p class="muted">Status: {{ $transaction->status }} @if($transaction->checkout_request_id) • Checkout: {{ $transaction->checkout_request_id }} @endif</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('mpesa.transactions.index') }}">Back</a>
                @if ($transaction->status === \App\Models\MpesaTransaction::STATUS_PENDING && $transaction->checkout_request_id)
                    <form method="POST" action="{{ route('mpesa.transactions.query', $transaction) }}">
                        @csrf
                        <button class="btn btn-primary" type="submit">Query STK</button>
                    </form>
                @endif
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

        <div class="grid" style="margin-top:1rem;gap:1.25rem;">
            <div class="panel">
                <h3 style="margin-top:0;">Summary</h3>
                <table>
                    <tbody>
                        <tr><th>Type</th><td>{{ $transaction->transaction_type ?? '-' }}</td></tr>
                        <tr><th>Amount</th><td>KES {{ number_format($transaction->amount, 2) }}</td></tr>
                        <tr><th>Phone</th><td>{{ $transaction->phone ?? '-' }}</td></tr>
                        <tr><th>Bill ref</th><td>{{ $transaction->bill_reference ?? '-' }}</td></tr>
                        <tr><th>Short code</th><td>{{ $transaction->business_short_code ?? '-' }}</td></tr>
                        <tr><th>Transaction date</th><td>{{ optional($transaction->transaction_date)->format('d M Y H:i') ?? '-' }}</td></tr>
                        <tr><th>Created</th><td>{{ optional($transaction->created_at)->format('d M Y H:i') ?? '-' }}</td></tr>
                    </tbody>
                </table>

                <div style="margin-top:1rem;display:grid;gap:0.4rem;">
                    @if ($transaction->payment)
                        <div class="muted">Linked payment: #{{ $transaction->payment->id }}</div>
                    @endif
                    @if ($transaction->subscriptionPayment)
                        <div class="muted">Linked subscription payment: #{{ $transaction->subscriptionPayment->id }}</div>
                    @endif
                    @if (! $transaction->payment && ! $transaction->subscriptionPayment)
                        <div class="muted">No payment linked yet.</div>
                    @endif
                </div>
            </div>

            <div class="panel">
                <h3 style="margin-top:0;">Meta</h3>
                <pre style="white-space:pre-wrap;margin:0;background:#0f172a;color:#f8fafc;padding:1rem;border-radius:8px;max-height:520px;overflow:auto;">{{ json_encode($transaction->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
            </div>
        </div>
    </section>
@endsection

