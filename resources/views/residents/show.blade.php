@extends('layouts.app')

@section('title', $resident->name . ' - Resident profile')
@section('page-breadcrumb', 'Residents / Profile')
@section('page-title', $resident->name)
@section('page-subtitle', 'Plot ' . ($resident->plot_number ?? 'N/A') . ' · Mobile ' . ($resident->mobile_number ?? 'N/A'))

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Snapshot</h2>
                <p class="muted">Receipt {{ $resident->receipt_number ?? 'N/A' }} · Default amount KES {{ number_format((float) $resident->amount, 2) }}</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('residents.index') }}">Back to register</a>
                <a class="btn btn-secondary" href="{{ route('payments.index') }}">Log payment</a>
                <a class="btn btn-secondary" href="{{ route('charges.index') }}">Service charges</a>
            </div>
        </div>
        <div class="grid" style="margin-top:1rem;">
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Email</div>
                <strong>{{ $resident->email ?? 'N/A' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Mobile</div>
                <strong>{{ $resident->mobile_number ?? 'N/A' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Category</div>
                <strong>{{ $resident->category->name ?? 'Uncategorized' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Receipt number</div>
                <strong>{{ $resident->receipt_number ?? 'N/A' }}</strong>
            </div>
            <div class="panel">
                <div class="muted" style="text-transform:uppercase;font-size:0.75rem;">Default amount</div>
                <strong>KES {{ number_format((float) $resident->amount, 2) }}</strong>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Charge summary</h2>
                <p class="muted">Compare expected amounts vs total paid so far.</p>
            </div>
            <span class="tag" style="background:#f1f5f9;color:#475569;">{{ $charges->count() }} items</span>
        </div>
        <div style="display:grid;gap:0.8rem;margin-top:1rem;">
            @forelse ($charges as $charge)
                @php $paid = $totalsByCharge->get($charge->id, 0); @endphp
                <div class="panel" style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                    <div>
                        <strong>{{ $charge->name }}</strong>
                        <p class="muted" style="margin:0;">{{ $charge->frequency }}</p>
                    </div>
                    <div style="text-align:right;">
                        <div>KES {{ number_format($paid, 2) }} / {{ number_format((float) $charge->amount, 2) }}</div>
                        <p class="muted" style="margin:0;">{{ $charge->description }}</p>
                    </div>
                </div>
            @empty
                <p class="muted">No service charges configured yet.</p>
            @endforelse
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Payment history</h2>
                <p class="muted">{{ $payments->count() }} records</p>
            </div>
            <span class="tag" style="background:#f1f5f9;color:#475569;">KES {{ number_format($payments->sum('amount'), 2) }} paid</span>
        </div>
        @if ($payments->isEmpty())
            <p class="empty-state">No payments recorded for this resident.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Charge</th>
                            <th>Amount</th>
                            <th>Reference</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td data-label="Date">{{ optional($payment->paid_on)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Charge">{{ $payment->serviceCharge->name ?? '-' }}</td>
                                <td data-label="Amount">KES {{ number_format($payment->amount, 2) }}</td>
                                <td data-label="Reference">{{ $payment->reference ?? $payment->method ?? '-' }}</td>
                                <td data-label="Notes">{{ $payment->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
