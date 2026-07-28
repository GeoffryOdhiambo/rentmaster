@extends('layouts.app')

@section('title', 'Financial reports - RentalMaster')
@section('page-breadcrumb', 'Home / Reports')
@section('page-title', 'Financial snapshot')
@section('page-subtitle', 'Keep an eye on receivables, payables, and cash position.')

@section('content')
    <section class="hero" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
        <div>
            <p class="muted" style="margin:0;">Total receivables</p>
            <h2 style="margin:0;">KES {{ number_format($totals['receivables'], 2) }}</h2>
            <p class="muted" style="margin:0;">Outstanding member contributions and fees.</p>
        </div>
        <div>
            <p class="muted" style="margin:0;">Total payables</p>
            <h2 style="margin:0;">KES {{ number_format($totals['payables'], 2) }}</h2>
            <p class="muted" style="margin:0;">Vendor and reimbursement pipeline.</p>
        </div>
        <div>
            <p class="muted" style="margin:0;">Cash at bank</p>
            <h2 style="margin:0;">KES {{ number_format($totals['cash'], 2) }}</h2>
            <p class="muted" style="margin:0;">Latest reconciled bank position.</p>
        </div>
        <div>
            <p class="muted" style="margin:0;">Net balance</p>
            <h2 style="margin:0;">KES {{ number_format($totals['net'], 2) }}</h2>
            <p class="muted" style="margin:0;">Receivables minus payables.</p>
            <p style="margin-top:0.5rem;font-weight:600;color:{{ $totals['variance'] >= 0 ? '#047857' : '#b91c1c' }};">
                Variance {{ $totals['variance'] >= 0 ? '+' : '' }}KES {{ number_format($totals['variance'], 2) }}
            </p>
        </div>
    </section>

    @if (session('status'))
        <div class="alert" style="margin:0;">{{ session('status') }}</div>
    @endif

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Accounts receivables</h2>
                <p class="muted">Summary of all contributions and inflows.</p>
            </div>
            <button class="btn btn-secondary" type="button" id="openLedgerModal">+ Add ledger entry</button>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Reference</th>
                        <th style="text-align:right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($receivables as $entry)
                        <tr style="{{ $entry->highlight ? 'background:#fef9c3;' : '' }}">
                            <td data-label="Category">
                                <strong>{{ $entry->category }}</strong>
                                @if ($entry->occurred_on)
                                    <p class="muted" style="margin:0;font-size:0.85rem;">{{ $entry->occurred_on->format('M j, Y') }}</p>
                                @endif
                            </td>
                            <td data-label="Reference">
                                {{ $entry->reference ?? '—' }}
                                @if ($entry->notes)
                                    <p class="muted" style="margin:0;font-size:0.85rem;">{{ $entry->notes }}</p>
                                @endif
                            </td>
                            <td data-label="Amount" style="text-align:right;">KES {{ number_format($entry->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">No receivables recorded yet.</td>
                        </tr>
                    @endforelse
                    <tr>
                        <td colspan="2" style="font-weight:600;text-align:right;">Total receivables</td>
                        <td style="text-align:right;font-weight:600;">KES {{ number_format($totals['receivables'], 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Accounts payables</h2>
                <p class="muted">Outstanding reimbursements, legal fees, and operating costs.</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Expense</th>
                        <th>Reference</th>
                        <th style="text-align:right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payables as $entry)
                        <tr style="{{ $entry->highlight ? 'background:#fee2e2;' : '' }}">
                            <td data-label="Expense">
                                <strong>{{ $entry->category }}</strong>
                                @if ($entry->occurred_on)
                                    <p class="muted" style="margin:0;font-size:0.85rem;">{{ $entry->occurred_on->format('M j, Y') }}</p>
                                @endif
                            </td>
                            <td data-label="Reference">
                                {{ $entry->reference ?? '—' }}
                                @if ($entry->notes)
                                    <p class="muted" style="margin:0;font-size:0.85rem;">{{ $entry->notes }}</p>
                                @endif
                            </td>
                            <td data-label="Amount" style="text-align:right;">KES {{ number_format($entry->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">No payables recorded yet.</td>
                        </tr>
                    @endforelse
                    <tr>
                        <td colspan="2" style="font-weight:600;text-align:right;">Total payables</td>
                        <td style="text-align:right;font-weight:600;">KES {{ number_format($totals['payables'], 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Cash position</h2>
                <p class="muted">Manual snapshots of reconciled cash balances.</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Reference</th>
                        <th style="text-align:right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cashEntries as $entry)
                        <tr>
                            <td data-label="Label">
                                <strong>{{ $entry->category }}</strong>
                                @if ($entry->occurred_on)
                                    <p class="muted" style="margin:0;font-size:0.85rem;">{{ $entry->occurred_on->format('M j, Y') }}</p>
                                @endif
                            </td>
                            <td data-label="Reference">
                                {{ $entry->reference ?? '—' }}
                                @if ($entry->notes)
                                    <p class="muted" style="margin:0;font-size:0.85rem;">{{ $entry->notes }}</p>
                                @endif
                            </td>
                            <td data-label="Amount" style="text-align:right;">KES {{ number_format($entry->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">No cash snapshots yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('modals')
    <div class="modal" id="ledgerModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true">
            <button class="modal-close" type="button" data-close-ledger aria-label="Close">&times;</button>
            <h2 class="modal-title">Add ledger entry</h2>
            <form method="POST" action="{{ route('reports.entries.store') }}" style="display:grid;gap:0.8rem;margin-top:1rem;">
                @csrf
                <label>
                    <span>Entry type</span>
                    <select name="entry_type" required>
                        <option value="receivable">Receivable</option>
                        <option value="payable">Payable</option>
                        <option value="cash">Cash snapshot</option>
                    </select>
                </label>
                <label>
                    <span>Category / description</span>
                    <input type="text" name="category" required>
                </label>
                <label>
                    <span>Reference / document</span>
                    <input type="text" name="reference">
                </label>
                <label>
                    <span>Amount</span>
                    <input type="number" name="amount" step="0.01" min="0" required>
                </label>
                <label>
                    <span>Date</span>
                    <input type="date" name="occurred_on">
                </label>
                <label>
                    <span>Notes</span>
                    <textarea name="notes" rows="3"></textarea>
                </label>
                <label style="display:flex;align-items:center;gap:0.4rem;">
                    <input type="checkbox" name="highlight" value="1">
                    Highlight row
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-ledger>Cancel</button>
                    <button class="btn btn-primary" type="submit">Save entry</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const ledgerModal = document.getElementById('ledgerModal');
        const openLedgerModalBtn = document.getElementById('openLedgerModal');
        const closeLedgerButtons = ledgerModal?.querySelectorAll('[data-close-ledger]') ?? [];

        function openLedgerModal() {
            ledgerModal?.classList.add('open');
            ledgerModal?.setAttribute('aria-hidden', 'false');
        }

        function closeLedgerModal() {
            ledgerModal?.classList.remove('open');
            ledgerModal?.setAttribute('aria-hidden', 'true');
        }

        openLedgerModalBtn?.addEventListener('click', openLedgerModal);
        closeLedgerButtons.forEach((btn) => btn.addEventListener('click', closeLedgerModal));
        ledgerModal?.addEventListener('click', (event) => {
            if (event.target === ledgerModal) {
                closeLedgerModal();
            }
        });
    </script>
@endpush
