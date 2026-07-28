@extends('layouts.app')

@section('title', 'Payments - RentalMaster')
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
                <button class="btn btn-secondary" type="button" id="openPaymentsImportModal">Import from Excel</button>
            </div>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @error('import_file')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror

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
                    <span>Payment type</span>
                    <select name="type" id="paymentType">
                        <option value="rent"    @selected(old('type','rent')==='rent')>Rent</option>
                        <option value="deposit" @selected(old('type')==='deposit')>Deposit</option>
                        <option value="refund"  @selected(old('type')==='refund')>Refund</option>
                        <option value="other"   @selected(old('type')==='other')>Other</option>
                    </select>
                </label>
                <label>
                    <span>Charge (optional)</span>
                    <select name="service_charge_id" id="chargeSelect">
                        <option value="">No charge selected</option>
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
                <label id="deductionsRow" style="display:none;">
                    <span>Deductions breakdown (for refund)</span>
                    <textarea name="deductions_notes" placeholder="e.g. Damage KES 2,000 | Unpaid rent KES 5,000">{{ old('deductions_notes') }}</textarea>
                    <small class="muted">List what was deducted from the deposit before refunding.</small>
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
                                <th>Type</th>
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
                                    <td data-label="Type">
                                        @php
                                            $typeColors = [
                                                'rent'    => 'background:#dbeafe;color:#1e40af;',
                                                'deposit' => 'background:#d1fae5;color:#065f46;',
                                                'refund'  => 'background:#fee2e2;color:#991b1b;',
                                                'other'   => 'background:#f1f5f9;color:#475569;',
                                            ];
                                            $tc = $typeColors[$payment->type ?? 'rent'] ?? $typeColors['other'];
                                        @endphp
                                        <span style="{{ $tc }}padding:0.18rem 0.55rem;border-radius:999px;font-size:0.72rem;font-weight:700;text-transform:capitalize;">
                                            {{ \App\Models\Payment::TYPES[$payment->type ?? 'rent'] ?? ucfirst($payment->type) }}
                                        </span>
                                    </td>
                                    <td data-label="Charge">{{ $payment->serviceCharge?->name ?? '—' }}</td>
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

@push('modals')
    <div class="modal" id="paymentsImportModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="paymentsImportTitle">
            <button class="modal-close" type="button" data-close-payments-import aria-label="Close import modal">&times;</button>
            <h2 class="modal-title" id="paymentsImportTitle">Import payments</h2>
            <p class="muted" style="margin-top:-0.25rem;">
                Upload an Excel/CSV file with <strong>plot_number</strong>, <strong>service_charge</strong>, and <strong>amount</strong>.
            </p>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin:0.75rem 0 1rem;">
                <a class="btn btn-secondary" href="{{ route('payments.import.template') }}">Download sample Excel</a>
            </div>
            <form method="POST" action="{{ route('payments.import') }}" enctype="multipart/form-data" style="display:grid;gap:0.8rem;">
                @csrf
                <label>
                    <span>Excel file</span>
                    <input type="file" name="import_file" accept=".xlsx,.xls,.csv" required>
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-payments-import>Cancel</button>
                    <button class="btn btn-primary" type="submit">Upload</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const chargeSelect = document.getElementById('chargeSelect');
        const amountInput = document.getElementById('amountInput');
        const paymentsImportModal = document.getElementById('paymentsImportModal');
        const openPaymentsImportBtn = document.getElementById('openPaymentsImportModal');
        const closePaymentsImportButtons = paymentsImportModal?.querySelectorAll('[data-close-payments-import]') ?? [];

        chargeSelect?.addEventListener('change', (event) => {
            const option = event.target.selectedOptions[0];
            if (option && option.dataset.amount && !amountInput.value) {
                amountInput.value = option.dataset.amount;
            }
        });

        // Show deductions field only for refund type
        const paymentTypeSelect = document.getElementById('paymentType');
        const deductionsRow     = document.getElementById('deductionsRow');
        const toggleDeductions  = () => {
            if (deductionsRow) {
                deductionsRow.style.display = paymentTypeSelect?.value === 'refund' ? '' : 'none';
            }
        };
        paymentTypeSelect?.addEventListener('change', toggleDeductions);
        toggleDeductions();

        function openPaymentsImportModal() {
            paymentsImportModal?.classList.add('open');
            paymentsImportModal?.setAttribute('aria-hidden', 'false');
        }

        function closePaymentsImportModal() {
            paymentsImportModal?.classList.remove('open');
            paymentsImportModal?.setAttribute('aria-hidden', 'true');
        }

        openPaymentsImportBtn?.addEventListener('click', openPaymentsImportModal);
        closePaymentsImportButtons.forEach((button) => button.addEventListener('click', closePaymentsImportModal));
        paymentsImportModal?.addEventListener('click', (event) => {
            if (event.target === paymentsImportModal) {
                closePaymentsImportModal();
            }
        });

        @if ($errors->has('import_file'))
            openPaymentsImportModal();
        @endif
    </script>
@endpush
