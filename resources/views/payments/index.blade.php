@extends('layouts.app')

@section('title', 'Payments - EstateAdmin')
@section('page-breadcrumb', 'Payments / Record')
@section('page-title', 'Payment tracking')
@section('page-subtitle', 'Record contributions for registration, subscriptions, and the war chest.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Log a payment</h2>
                <p class="muted">Attach inflows to residents, charges, and invoices.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('residents.index') }}">Residents</a>
                <a class="btn btn-secondary" href="{{ route('charges.index') }}">Service charges</a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <div class="grid" style="margin-top:1rem;gap:1.5rem;">
            <form method="POST" action="{{ route('payments.store') }}" style="display:grid;gap:1rem;">
                @csrf
                <label>
                    <span>Resident</span>
                    <select name="resident_id" required>
                        <option value="">Select resident...</option>
                        @foreach ($residents as $resident)
                            <option value="{{ $resident->id }}" @selected(old('resident_id') == $resident->id)>
                                {{ $resident->name }} @if($resident->plot_number) ({{ $resident->plot_number }}) @endif
                            </option>
                        @endforeach
                    </select>
                    @error('resident_id')
                        <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                    @enderror
                </label>
                <label>
                    <span>Charge</span>
                    <select name="service_charge_id" id="chargeSelect" required>
                        <option value="">Choose fee...</option>
                        @foreach ($charges as $charge)
                            <option value="{{ $charge->id }}" data-amount="{{ $charge->amount }}" @selected(old('service_charge_id') == $charge->id)>
                                {{ $charge->name }} (KES {{ number_format($charge->amount, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('service_charge_id')
                        <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                    @enderror
                </label>
                <div class="grid">
                    <label>
                        <span>Amount (KES)</span>
                        <input type="number" name="amount" id="amountInput" value="{{ old('amount') }}" step="0.01" min="0" required>
                        @error('amount')
                            <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                        @enderror
                    </label>
                    <label>
                        <span>Paid on</span>
                        <input type="date" name="paid_on" value="{{ old('paid_on', now()->toDateString()) }}">
                        @error('paid_on')
                            <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
                <label>
                    <span>Reference (M-Pesa Txn, receipt, etc.)</span>
                    <input type="text" name="reference" value="{{ old('reference') }}" placeholder="e.g. QKH12345X">
                    @error('reference')
                        <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                    @enderror
                </label>
                <label>
                    <span>Payment method</span>
                    <input type="text" name="method" value="{{ old('method', 'M-Pesa Paybill 522522') }}">
                    @error('method')
                        <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                    @enderror
                </label>
                <label>
                    <span>Apply to invoice</span>
                    <select name="invoice_id">
                        <option value="">None</option>
                        @foreach ($openInvoices as $invoice)
                            <option value="{{ $invoice->id }}" @selected(old('invoice_id') == $invoice->id)>
                                {{ $invoice->number }} - {{ $invoice->resident->name }} (Balance KES {{ number_format($invoice->balance, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('invoice_id')
                        <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                    @enderror
                </label>
                <label>
                    <span>Notes</span>
                    <textarea name="notes" placeholder="Optional comments">{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                    @enderror
                </label>
                <div style="text-align:right;">
                    <button class="btn btn-primary" type="submit">Record payment</button>
                </div>
            </form>

            <div class="panel" style="max-height:580px;overflow:auto;">
                <div class="card-header" style="padding:0;margin-bottom:0.5rem;">
                    <h3 style="margin:0;">Recent payments</h3>
                    <span class="tag" style="background:#f1f5f9;color:#475569;">{{ $payments->count() }} entries</span>
                </div>
                @if ($payments->isEmpty())
                    <p class="empty-state">No payments have been logged yet.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Resident</th>
                                <th>Charge</th>
                                <th>Amount</th>
                                <th>Reference / Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td data-label="Date">{{ optional($payment->paid_on)->format('d M Y') ?? '-' }}</td>
                                    <td data-label="Resident">{{ $payment->resident->name }}</td>
                                    <td data-label="Charge">{{ $payment->serviceCharge->name }}</td>
                                    <td data-label="Amount">KES {{ number_format($payment->amount, 2) }}</td>
                                    <td data-label="Reference">
                                        @if ($payment->reference)
                                            {{ $payment->reference }}
                                        @else
                                            <span class="muted">{{ $payment->method ?? '-' }}</span>
                                        @endif
                                        @if ($payment->invoice)
                                            <div class="muted">Invoice {{ $payment->invoice->number }}</div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const chargeSelect = document.getElementById('chargeSelect');
        const amountInput = document.getElementById('amountInput');

        chargeSelect?.addEventListener('change', (event) => {
            const option = event.target.selectedOptions[0];
            if (option && option.dataset.amount && !amountInput.value) {
                amountInput.value = option.dataset.amount;
            }
        });
    </script>
@endpush
