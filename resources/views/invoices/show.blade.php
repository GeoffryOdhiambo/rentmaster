@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->number)
@section('page-breadcrumb', 'Invoices / Detail')
@section('page-title', 'Invoice ' . $invoice->number)
@section('page-subtitle', 'Issued ' . (optional($invoice->issue_date)->format('d M Y') ?? '-') . ' - Due ' . (optional($invoice->due_date)->format('d M Y') ?? '-'))

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Summary</h2>
                <p class="muted">Bill to {{ $invoice->resident->name }} - Plot {{ $invoice->resident->plot_number ?? 'N/A' }}</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                <span class="tag" style="background:#e0f2fe;color:#0369a1;">{{ ucfirst($invoice->status) }}</span>
                @if ((float) $invoice->balance > 0)
                    <button class="btn btn-primary" type="button" id="openPayNow">Pay now</button>
                    <button class="btn btn-secondary" type="button" id="openStkModal">Send STK</button>
                @endif
                <a class="btn btn-secondary" href="{{ route('invoices.print', $invoice) }}">Print</a>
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
            <p class="muted">No payments have been applied yet.</p>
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

@push('modals')
    <div class="modal" id="payNowModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="payNowTitle">
            <button class="modal-close" type="button" data-close-pay aria-label="Close pay now modal">&times;</button>
            <h2 class="modal-title" id="payNowTitle">Record payment</h2>
            <p class="muted" style="margin-bottom:1rem;">
                Invoice <strong>{{ $invoice->number }}</strong> &middot; Balance KES {{ number_format($invoice->balance, 2) }}
            </p>

            @php
                $defaultChargeId = $invoice->service_charge_id
                    ?? ($invoice->items->firstWhere('service_charge_id')?->service_charge_id);
            @endphp

            <form method="POST" action="{{ route('payments.store') }}" style="display:grid;gap:0.8rem;">
                @csrf
                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                <input type="hidden" name="resident_id" value="{{ $invoice->resident_id }}">
                <input type="hidden" name="redirect_to" value="{{ route('invoices.show', $invoice) }}">

                <label>
                    <span>Service charge</span>
                    <select name="service_charge_id" required>
                        <option value="">Select charge</option>
                        @foreach (($charges ?? collect()) as $charge)
                            <option value="{{ $charge->id }}" {{ (string) old('service_charge_id', $defaultChargeId) === (string) $charge->id ? 'selected' : '' }}>
                                {{ $charge->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('service_charge_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span>Amount (KES)</span>
                    <input type="number" min="0" step="0.01" name="amount" value="{{ old('amount', $invoice->balance) }}" required>
                    @error('amount') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <label>
                        <span>Paid on</span>
                        <input type="date" name="paid_on" value="{{ old('paid_on', now()->toDateString()) }}">
                        @error('paid_on') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        <span>Method</span>
                        <input type="text" name="method" value="{{ old('method', 'MPesa') }}" placeholder="MPesa / Cash / Bank">
                        @error('method') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label>
                    <span>Reference (optional)</span>
                    <input type="text" name="reference" value="{{ old('reference') }}" placeholder="MPesa code / receipt no">
                    @error('reference') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <label>
                    <span>Notes (optional)</span>
                    <textarea name="notes" placeholder="Optional note">{{ old('notes') }}</textarea>
                    @error('notes') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>

                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-pay>Cancel</button>
                    <button class="btn btn-primary" type="submit">Save payment</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal" id="stkModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="stkTitle">
            <button class="modal-close" type="button" data-close-stk aria-label="Close STK modal">&times;</button>
            <h2 class="modal-title" id="stkTitle">Send M-Pesa STK</h2>
            <p class="muted" style="margin-bottom:1rem;">
                Invoice <strong>{{ $invoice->number }}</strong> &middot; Amount KES {{ number_format($invoice->balance, 2) }}
            </p>
            <form method="POST" action="{{ route('invoices.stk', $invoice) }}" style="display:grid;gap:0.8rem;">
                @csrf
                <label>
                    <span>Phone number</span>
                    <input type="text" name="phone" value="{{ old('phone', $invoice->resident->mobile_number) }}" placeholder="2547XXXXXXXX" required>
                    @error('phone') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-stk>Cancel</button>
                    <button class="btn btn-primary" type="submit">Send STK</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const payModal = document.getElementById('payNowModal');
        const openPayBtn = document.getElementById('openPayNow');
        const closePayButtons = payModal?.querySelectorAll('[data-close-pay]') ?? [];

        const stkModal = document.getElementById('stkModal');
        const openStkBtn = document.getElementById('openStkModal');
        const closeStkButtons = stkModal?.querySelectorAll('[data-close-stk]') ?? [];

        const open = (target) => {
            target?.classList.add('open');
            target?.setAttribute('aria-hidden', 'false');
        };

        const close = (target) => {
            target?.classList.remove('open');
            target?.setAttribute('aria-hidden', 'true');
        };

        openPayBtn?.addEventListener('click', () => open(payModal));
        closePayButtons.forEach((btn) => btn.addEventListener('click', () => close(payModal)));
        openStkBtn?.addEventListener('click', () => open(stkModal));
        closeStkButtons.forEach((btn) => btn.addEventListener('click', () => close(stkModal)));

        payModal?.addEventListener('click', (event) => {
            if (event.target === payModal) {
                close(payModal);
            }
        });

        stkModal?.addEventListener('click', (event) => {
            if (event.target === stkModal) {
                close(stkModal);
            }
        });

        @if ($errors->any() && ! $errors->has('stk'))
            open(payModal);
        @endif

        @if ($errors->has('stk') || $errors->has('phone'))
            open(stkModal);
        @endif
    </script>
@endpush
