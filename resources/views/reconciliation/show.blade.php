@extends('layouts.app')

@section('title', 'Reconciliation Row - EstateAdmin')
@section('page-breadcrumb', 'Reconciliation / Review')
@section('page-title', 'Reconciliation review')
@section('page-subtitle', 'Match a statement row into a payment, or ignore it.')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Row #{{ $reconciliation->id }}</h2>
                <p class="muted">Status: {{ $reconciliation->status }} • Source: {{ $reconciliation->source }}</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a class="btn btn-secondary" href="{{ route('reconciliation.index') }}">Back</a>
                @if ($reconciliation->status === \App\Models\Reconciliation::STATUS_PENDING)
                    <form method="POST" action="{{ route('reconciliation.ignore', $reconciliation) }}">
                        @csrf
                        <button class="btn btn-secondary" type="submit">Ignore</button>
                    </form>
                    <form method="POST" action="{{ route('reconciliation.bulk-status') }}">
                        @csrf
                        <input type="hidden" name="reconciliation_ids[]" value="{{ $reconciliation->id }}">
                        <input type="hidden" name="status" value="{{ \App\Models\Reconciliation::STATUS_FAILED }}">
                        <button class="btn btn-secondary" type="submit">Mark failed</button>
                    </form>
                @endif
                @if ($reconciliation->status === \App\Models\Reconciliation::STATUS_MATCHED && $reconciliation->payment_id)
                    <form method="POST" action="{{ route('reconciliation.unmatch', $reconciliation) }}">
                        @csrf
                        <button class="btn btn-secondary" type="submit">Unmatch</button>
                    </form>
                @endif
                @if (in_array($reconciliation->status, [\App\Models\Reconciliation::STATUS_IGNORED, \App\Models\Reconciliation::STATUS_FAILED], true) && ! $reconciliation->payment_id)
                    <form method="POST" action="{{ route('reconciliation.bulk-status') }}">
                        @csrf
                        <input type="hidden" name="reconciliation_ids[]" value="{{ $reconciliation->id }}">
                        <input type="hidden" name="status" value="{{ \App\Models\Reconciliation::STATUS_PENDING }}">
                        <button class="btn btn-secondary" type="submit">Restore pending</button>
                    </form>
                @endif
            </div>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @error('match')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror
        @error('ignore')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror
        @error('update')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror
        @error('unmatch')
            <div class="alert" style="margin-top:1rem;border-left-color:#f87171;background:#fef2f2;color:#b91c1c;">
                {{ $message }}
            </div>
        @enderror

        <div class="grid" style="margin-top:1.25rem;gap:1.25rem;">
            <div class="panel">
                <h3 style="margin-top:0;">Statement row</h3>
                <table>
                    <tbody>
                        <tr><th>Date</th><td>{{ optional($reconciliation->occurred_on)->format('d M Y') ?? '-' }}</td></tr>
                        <tr><th>Amount</th><td>KES {{ number_format((float) $reconciliation->amount, 2) }}</td></tr>
                        <tr><th>Plot</th><td>{{ $reconciliation->plot_number ?? '-' }}</td></tr>
                        <tr><th>Reference</th><td>{{ $reconciliation->reference ?? '-' }}</td></tr>
                        <tr><th>Name</th><td>{{ $reconciliation->name ?? '-' }}</td></tr>
                        <tr><th>Processed</th><td>{{ optional($reconciliation->processed_at)->format('d M Y H:i') ?? '-' }}</td></tr>
                    </tbody>
                </table>

                @if ($reconciliation->payment_id)
                    <p class="muted" style="margin-top:0.9rem;">Linked payment: #{{ $reconciliation->payment_id }}</p>
                @endif
            </div>

            <div class="panel">
                <h3 style="margin-top:0;">Edit row</h3>
                @if ($reconciliation->status !== \App\Models\Reconciliation::STATUS_PENDING || $reconciliation->payment_id)
                    <p class="muted">Only pending rows without payments can be edited.</p>
                @else
                    <form method="POST" action="{{ route('reconciliation.update', $reconciliation) }}" style="display:grid;gap:0.9rem;">
                        @csrf
                        @method('PATCH')
                        <div class="grid">
                            <label>
                                <span>Date</span>
                                <input type="date" name="occurred_on" value="{{ old('occurred_on', optional($reconciliation->occurred_on)->toDateString()) }}">
                            </label>
                            <label>
                                <span>Amount (KES)</span>
                                <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', (float) $reconciliation->amount) }}" required>
                            </label>
                        </div>
                        <div class="grid">
                            <label>
                                <span>Plot / Unit</span>
                                <input type="text" name="plot_number" value="{{ old('plot_number', $reconciliation->plot_number) }}">
                            </label>
                            <label>
                                <span>Reference</span>
                                <input type="text" name="reference" value="{{ old('reference', $reconciliation->reference) }}">
                            </label>
                        </div>
                        <label>
                            <span>Name</span>
                            <input type="text" name="name" value="{{ old('name', $reconciliation->name) }}">
                        </label>
                        <label>
                            <span>Source</span>
                            <input type="text" name="source" value="{{ old('source', $reconciliation->source) }}">
                        </label>
                        <div style="display:flex;justify-content:flex-end;">
                            <button class="btn btn-secondary" type="submit">Save changes</button>
                        </div>
                    </form>
                @endif
            </div>

            <div class="panel">
                <h3 style="margin-top:0;">Manual match</h3>
                @if ($reconciliation->status !== \App\Models\Reconciliation::STATUS_PENDING)
                    <p class="muted">This row is not pending, so it cannot be matched.</p>
                @else
                    <form method="POST" action="{{ route('reconciliation.match', $reconciliation) }}" style="display:grid;gap:0.9rem;">
                        @csrf
                        <label>
                            <span>Resident</span>
                            <select name="resident_id" required>
                                <option value="">Select resident...</option>
                                @foreach ($residents as $resident)
                                    <option value="{{ $resident->id }}" @selected(old('resident_id', $suggestedResidentId) == $resident->id)>
                                        {{ $resident->name }} @if($resident->plot_number) ({{ $resident->plot_number }}) @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('resident_id')
                                <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                            @enderror
                        </label>

                        <label>
                            <span>Service charge</span>
                            <select name="service_charge_id" required>
                                <option value="">Select service charge...</option>
                                @foreach ($charges as $charge)
                                    <option value="{{ $charge->id }}" @selected(old('service_charge_id', $defaultChargeId) == $charge->id)>
                                        {{ $charge->name }} (KES {{ number_format($charge->amount, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('service_charge_id')
                                <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                            @enderror
                        </label>

                        <label>
                            <span>Apply to invoice (optional)</span>
                            <select name="invoice_id">
                                <option value="">None</option>
                                @foreach ($openInvoices as $invoice)
                                    <option value="{{ $invoice->id }}" @selected(old('invoice_id') == $invoice->id)>
                                        {{ $invoice->number }} (Balance KES {{ number_format($invoice->balance, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('invoice_id')
                                <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                            @enderror
                        </label>

                        <div class="grid">
                            <label>
                                <span>Paid on</span>
                                <input type="date" name="paid_on" value="{{ old('paid_on', optional($reconciliation->occurred_on)->toDateString() ?? now()->toDateString()) }}">
                                @error('paid_on')
                                    <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                                @enderror
                            </label>
                            <label>
                                <span>Reference</span>
                                <input type="text" name="reference" value="{{ old('reference', $reconciliation->reference ?? $reconciliation->plot_number) }}" placeholder="Receipt / txn id">
                                @error('reference')
                                    <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                                @enderror
                            </label>
                        </div>

                        <label>
                            <span>Method</span>
                            <input type="text" name="method" value="{{ old('method', 'Reconciliation') }}">
                            @error('method')
                                <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                            @enderror
                        </label>

                        <label>
                            <span>Notes</span>
                            <textarea name="notes" placeholder="Optional">{{ old('notes', 'Reconciled from ' . ($reconciliation->source ?? 'import')) }}</textarea>
                            @error('notes')
                                <span class="muted" style="color:#b91c1c;">{{ $message }}</span>
                            @enderror
                        </label>

                        <div style="display:flex;justify-content:flex-end;">
                            <button class="btn btn-primary" type="submit">Create payment</button>
                        </div>
                    </form>
                @endif
            </div>

            <div class="panel" style="grid-column: 1 / -1;">
                <h3 style="margin-top:0;">Raw data</h3>
                <pre style="white-space:pre-wrap;margin:0;background:#0f172a;color:#f8fafc;padding:1rem;border-radius:14px;max-height:420px;overflow:auto;">{{ json_encode($reconciliation->raw, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
            </div>
        </div>
    </section>
@endsection
