@extends('layouts.app')

@section('title', 'Reconciliation - RentalMaster')
@section('page-breadcrumb', 'Reconciliation / Import')
@section('page-title', 'Reconciliation')
@section('page-subtitle', 'Import bank/M-Pesa statements, then auto-match to residents and invoices.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Statement reconciliation</h2>
                <p class="muted">Upload statement rows (date, amount, reference, name, plot_number) and let RentalMaster create payments.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('reconciliation.import-mapping') }}">Import with mapping</a>
                <a class="btn btn-secondary" href="{{ route('reconciliation.import.template') }}">Download template</a>
                <button class="btn btn-secondary" type="button" id="openReconImportModal">Import statement</button>
                <form method="POST" action="{{ route('reconciliation.auto-match') }}">
                    @csrf
                    <input type="hidden" name="limit" value="200">
                    <button class="btn btn-primary" type="submit">Auto-match</button>
                </form>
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

        @if (! empty($statusSummary))
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:1rem;">
                <span class="tag" style="background:#f1f5f9;color:#475569;">Total {{ $statusSummary['total'] ?? 0 }}</span>
                <span class="tag" style="background:#fffbeb;color:#b45309;">Pending {{ $statusSummary['pending'] ?? 0 }}</span>
                <span class="tag" style="background:#ecfdf5;color:#047857;">Matched {{ $statusSummary['matched'] ?? 0 }}</span>
                <span class="tag" style="background:#f1f5f9;color:#475569;">Ignored {{ $statusSummary['ignored'] ?? 0 }}</span>
                <span class="tag" style="background:#fef2f2;color:#b91c1c;">Failed {{ $statusSummary['failed'] ?? 0 }}</span>
            </div>
        @endif

        <div class="grid" style="margin-top:1.5rem;gap:1.5rem;">
            <div class="card" style="padding:1rem;">
                <h3 style="margin:0;">Pending</h3>
                <p class="muted" style="margin-top:0.25rem;">Rows that could not be matched yet.</p>
                @if ($pending->isEmpty())
                    <p class="muted">No pending rows.</p>
                @else
                    <form method="POST" action="{{ route('reconciliation.bulk-status') }}" id="reconBulkStatusForm">
                        @csrf
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.75rem;">
                            <button class="btn btn-secondary" type="submit" name="status" value="{{ \App\Models\Reconciliation::STATUS_IGNORED }}">Ignore selected</button>
                            <button class="btn btn-secondary" type="submit" name="status" value="{{ \App\Models\Reconciliation::STATUS_FAILED }}">Mark failed</button>
                        </div>
                        <table class="table" style="margin-top:1rem;">
                            <thead>
                            <tr>
                                <th style="width:32px;"></th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Plot</th>
                                <th>Reference</th>
                                <th>Name</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($pending as $row)
                                <tr>
                                    <td data-label="Select">
                                        <input type="checkbox" name="reconciliation_ids[]" value="{{ $row->id }}">
                                    </td>
                                    <td data-label="Date">{{ optional($row->occurred_on)->format('d M Y') ?? '-' }}</td>
                                    <td data-label="Amount">KES {{ number_format((float) $row->amount, 2) }}</td>
                                    <td data-label="Plot">{{ $row->plot_number ?? '-' }}</td>
                                    <td data-label="Reference">{{ $row->reference ?? '-' }}</td>
                                    <td data-label="Name">{{ $row->name ?? '-' }}</td>
                                    <td data-label="Review" style="text-align:right;white-space:nowrap;">
                                        <a class="btn btn-secondary" href="{{ route('reconciliation.show', $row) }}">Review</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </form>
                    <script>
                        (function () {
                            const bulkForm = document.getElementById('reconBulkStatusForm');
                            if (!bulkForm) return;
                            bulkForm.addEventListener('submit', (event) => {
                                const checked = bulkForm.querySelectorAll('input[name="reconciliation_ids[]"]:checked');
                                if (!checked.length) {
                                    event.preventDefault();
                                    alert('Select at least one row.');
                                }
                            });
                        })();
                    </script>
                @endif
            </div>

            <div class="card" style="padding:1rem;">
                <h3 style="margin:0;">Recently matched</h3>
                <p class="muted" style="margin-top:0.25rem;">Rows that were converted into payments.</p>
                @if ($matched->isEmpty())
                    <p class="muted">No matched rows yet.</p>
                @else
                    <table class="table" style="margin-top:1rem;">
                        <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Plot</th>
                            <th>Payment</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($matched as $row)
                            <tr>
                                <td data-label="Date">{{ optional($row->occurred_on)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Amount">KES {{ number_format((float) $row->amount, 2) }}</td>
                                <td data-label="Plot">{{ $row->plot_number ?? '-' }}</td>
                                <td data-label="Payment">
                                    @if ($row->payment_id)
                                        #{{ $row->payment_id }}
                                    @else
                                        <span class="muted">-</span>
                                    @endif
                                </td>
                                <td data-label="Details" style="text-align:right;white-space:nowrap;">
                                    <a class="btn btn-secondary" href="{{ route('reconciliation.show', $row) }}">Details</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="card" style="padding:1rem;">
                <h3 style="margin:0;">Ignored</h3>
                <p class="muted" style="margin-top:0.25rem;">Rows you decided not to process.</p>
                @if (($ignored ?? collect())->isEmpty())
                    <p class="muted">No ignored rows.</p>
                @else
                    <table class="table" style="margin-top:1rem;">
                        <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Plot</th>
                            <th>Reference</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($ignored as $row)
                            <tr>
                                <td data-label="Date">{{ optional($row->occurred_on)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Amount">KES {{ number_format((float) $row->amount, 2) }}</td>
                                <td data-label="Plot">{{ $row->plot_number ?? '-' }}</td>
                                <td data-label="Reference">{{ $row->reference ?? '-' }}</td>
                                <td data-label="Details" style="text-align:right;white-space:nowrap;">
                                    <a class="btn btn-secondary" href="{{ route('reconciliation.show', $row) }}">Details</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="card" style="padding:1rem;">
                <h3 style="margin:0;">Failed</h3>
                <p class="muted" style="margin-top:0.25rem;">Rows that need attention (bad data, duplicates, etc.).</p>
                @if (($failed ?? collect())->isEmpty())
                    <p class="muted">No failed rows.</p>
                @else
                    <table class="table" style="margin-top:1rem;">
                        <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Plot</th>
                            <th>Reference</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($failed as $row)
                            <tr>
                                <td data-label="Date">{{ optional($row->occurred_on)->format('d M Y') ?? '-' }}</td>
                                <td data-label="Amount">KES {{ number_format((float) $row->amount, 2) }}</td>
                                <td data-label="Plot">{{ $row->plot_number ?? '-' }}</td>
                                <td data-label="Reference">{{ $row->reference ?? '-' }}</td>
                                <td data-label="Details" style="text-align:right;white-space:nowrap;">
                                    <a class="btn btn-secondary" href="{{ route('reconciliation.show', $row) }}">Details</a>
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
    <div class="modal" id="reconImportModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="reconImportTitle">
            <button class="modal-close" type="button" data-close-recon-import aria-label="Close import modal">&times;</button>
            <h2 class="modal-title" id="reconImportTitle">Import statement</h2>
            <p class="muted" style="margin-top:-0.25rem;">
                Upload an Excel/CSV file with at least <strong>amount</strong> and a <strong>date</strong> column.
            </p>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.75rem;">
                <a class="btn btn-secondary" href="{{ route('reconciliation.import.template') }}">Download template</a>
            </div>
            <form method="POST" action="{{ route('reconciliation.import') }}" enctype="multipart/form-data" style="display:grid;gap:0.8rem;margin-top:1rem;">
                @csrf
                <label>
                    <span>Source</span>
                    <input type="text" name="source" value="{{ old('source', 'bank') }}" placeholder="bank or mpesa">
                </label>
                <label>
                    <span>Excel file</span>
                    <input type="file" name="import_file" accept=".xlsx,.xls,.csv" required>
                </label>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" data-close-recon-import>Cancel</button>
                    <button class="btn btn-primary" type="submit">Upload</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const reconImportModal = document.getElementById('reconImportModal');
        const openReconImportModalBtn = document.getElementById('openReconImportModal');
        const closeReconImportButtons = reconImportModal?.querySelectorAll('[data-close-recon-import]') ?? [];

        function openReconImportModal() {
            reconImportModal?.classList.add('open');
            reconImportModal?.setAttribute('aria-hidden', 'false');
        }

        function closeReconImportModal() {
            reconImportModal?.classList.remove('open');
            reconImportModal?.setAttribute('aria-hidden', 'true');
        }

        openReconImportModalBtn?.addEventListener('click', openReconImportModal);
        closeReconImportButtons.forEach((button) => button.addEventListener('click', closeReconImportModal));
        reconImportModal?.addEventListener('click', (event) => {
            if (event.target === reconImportModal) {
                closeReconImportModal();
            }
        });

        @if ($errors->has('import_file'))
            openReconImportModal();
        @endif
    </script>
@endpush
