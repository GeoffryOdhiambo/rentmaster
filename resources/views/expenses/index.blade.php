@extends('layouts.app')

@section('title', 'Income & Expenses')
@section('page-title', 'Income & Expenses')
@section('page-subtitle', 'Track income and expense entries for your property')
@section('page-breadcrumb', 'Finance / Ledger')

@section('content')

@if(session('success'))
<div class="alert">{{ session('success') }}</div>
@endif

@php
    $incomeTotal  = (float) ($totals['income'] ?? 0);
    $expenseTotal = (float) ($totals['expense'] ?? 0);
    $netTotal     = $incomeTotal - $expenseTotal;
@endphp

{{-- SUMMARY CARDS --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:1.5rem;">
    <section class="card" style="padding:1.25rem 1.5rem;border-left:4px solid #10b981;">
        <div style="font-size:0.78rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.4rem;">Total Income</div>
        <div style="font-size:1.6rem;font-weight:700;color:#10b981;">KES {{ number_format($incomeTotal, 2) }}</div>
    </section>
    <section class="card" style="padding:1.25rem 1.5rem;border-left:4px solid #ef4444;">
        <div style="font-size:0.78rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.4rem;">Total Expenses</div>
        <div style="font-size:1.6rem;font-weight:700;color:#ef4444;">KES {{ number_format($expenseTotal, 2) }}</div>
    </section>
    <section class="card" style="padding:1.25rem 1.5rem;border-left:4px solid {{ $netTotal >= 0 ? '#0ea5e9' : '#f59e0b' }};">
        <div style="font-size:0.78rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.4rem;">Net Balance</div>
        <div style="font-size:1.6rem;font-weight:700;color:{{ $netTotal >= 0 ? '#0ea5e9' : '#f59e0b' }};">KES {{ number_format($netTotal, 2) }}</div>
    </section>
</div>

{{-- RECORD ENTRY FORM --}}
<section class="card" style="padding:1.25rem 1.5rem;background:#f8fafc;margin-bottom:1.5rem;">
    <h3 style="margin:0 0 1rem;font-size:1rem;">Record entry</h3>
        <form method="POST" action="{{ route('expenses.store') }}">
            @csrf
            @if($errors->any())
                <div style="background:#fee2e2;color:#991b1b;padding:0.5rem 0.75rem;border-radius:6px;font-size:0.85rem;margin-bottom:0.75rem;">
                    {{ $errors->first() }}
                </div>
            @endif
            <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:flex-end;">
                <label style="display:flex;flex-direction:column;gap:0.25rem;font-size:0.85rem;min-width:120px;flex:1;">
                    Type <span style="color:#b91c1c;">*</span>
                    <select name="entry_type" required style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.6rem;background:#fff;font-size:0.9rem;">
                        <option value="expense" {{ old('entry_type')==='expense'||!old('entry_type')?'selected':'' }}>Expense</option>
                        <option value="income" {{ old('entry_type')==='income'?'selected':'' }}>Income</option>
                    </select>
                </label>
                <label style="display:flex;flex-direction:column;gap:0.25rem;font-size:0.85rem;min-width:140px;flex:1;">
                    Category <span style="color:#b91c1c;">*</span>
                    <select name="category" required style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.6rem;background:#fff;font-size:0.9rem;">
                        @foreach($categories as $val => $label)
                            <option value="{{ $val }}" {{ old('category')===$val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label style="display:flex;flex-direction:column;gap:0.25rem;font-size:0.85rem;min-width:130px;flex:1;">
                    Amount (KES) <span style="color:#b91c1c;">*</span>
                    <input type="number" name="amount" value="{{ old('amount') }}" required min="0" step="0.01" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.6rem;font-size:0.9rem;">
                </label>
                <label style="display:flex;flex-direction:column;gap:0.25rem;font-size:0.85rem;min-width:130px;flex:1;">
                    Date <span style="color:#b91c1c;">*</span>
                    <input type="date" name="occurred_on" value="{{ old('occurred_on', date('Y-m-d')) }}" required style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.6rem;font-size:0.9rem;">
                </label>
                <label style="display:flex;flex-direction:column;gap:0.25rem;font-size:0.85rem;min-width:130px;flex:1;">
                    Reference
                    <input type="text" name="reference" value="{{ old('reference') }}" placeholder="Receipt #, Invoice #" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.6rem;font-size:0.9rem;">
                </label>
                <label style="display:flex;flex-direction:column;gap:0.25rem;font-size:0.85rem;min-width:180px;flex:2;">
                    Notes
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Description..." style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.6rem;font-size:0.9rem;">
                </label>
                <div style="padding-bottom:0.05rem;">
                    <button type="submit" class="btn btn-primary">+ Record</button>
                </div>
            </div>
        </form>
</section>

{{-- FILTER --}}
<section class="card" style="padding:1.25rem 1.5rem;margin-bottom:1.5rem;">
    <h3 style="margin:0 0 1rem;font-size:1rem;">Filter entries</h3>
    <form method="GET" action="{{ route('expenses.index') }}" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:flex-end;">
        <label style="display:flex;flex-direction:column;gap:0.3rem;">
            <span style="font-size:0.82rem;color:#64748b;">Type</span>
            <select name="type" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.75rem;font-size:0.9rem;background:#fff;">
                <option value="">All</option>
                <option value="income" {{ request('type')==='income'?'selected':'' }}>Income</option>
                <option value="expense" {{ request('type')==='expense'?'selected':'' }}>Expense</option>
            </select>
        </label>
        <label style="display:flex;flex-direction:column;gap:0.3rem;">
            <span style="font-size:0.82rem;color:#64748b;">Category</span>
            <select name="category" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.75rem;font-size:0.9rem;background:#fff;">
                <option value="">All categories</option>
                @foreach($categories as $val => $label)
                    <option value="{{ $val }}" {{ request('category')===$val?'selected':'' }}>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label style="display:flex;flex-direction:column;gap:0.3rem;">
            <span style="font-size:0.82rem;color:#64748b;">From</span>
            <input type="date" name="from" value="{{ request('from') }}" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.75rem;font-size:0.9rem;">
        </label>
        <label style="display:flex;flex-direction:column;gap:0.3rem;">
            <span style="font-size:0.82rem;color:#64748b;">To</span>
            <input type="date" name="to" value="{{ request('to') }}" style="border:1px solid #e2e8f0;border-radius:6px;padding:0.45rem 0.75rem;font-size:0.9rem;">
        </label>
        <div style="display:flex;gap:0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</section>

{{-- ENTRIES TABLE --}}
<section class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:1rem 1.5rem;border-bottom:1px solid #f1f5f9;">
        <h2 style="font-size:1.05rem;font-weight:600;color:#0f172a;margin:0;">Ledger Entries <span style="font-size:0.85rem;color:#64748b;font-weight:400;">({{ $entries->total() }})</span></h2>
    </div>
    @if($entries->isEmpty())
        <p class="empty-state">No entries found. Record your first income or expense above.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Reference</th>
                        <th>Notes</th>
                        <th style="text-align:right;">Amount</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entries as $entry)
                        <tr>
                            <td data-label="Date">{{ optional($entry->occurred_on)->format('d M Y') ?? '—' }}</td>
                            <td data-label="Type">
                                @if($entry->entry_type === 'income')
                                    <span style="background:#d1fae5;color:#065f46;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.72rem;font-weight:600;">Income</span>
                                @else
                                    <span style="background:#fee2e2;color:#991b1b;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.72rem;font-weight:600;">Expense</span>
                                @endif
                            </td>
                            <td data-label="Category">{{ \App\Http\Controllers\ExpenseController::CATEGORIES[$entry->category] ?? $entry->category }}</td>
                            <td data-label="Reference">{{ $entry->reference ?? '—' }}</td>
                            <td data-label="Notes">{{ $entry->notes ?? '—' }}</td>
                            <td data-label="Amount" style="text-align:right;font-weight:600;color:{{ $entry->entry_type==='income'?'#10b981':'#ef4444' }};">
                                {{ $entry->entry_type==='expense'?'-':'+' }} KES {{ number_format($entry->amount, 2) }}
                            </td>
                            <td>
                                <form method="POST" action="{{ route('expenses.destroy', $entry) }}" onsubmit="return confirm('Delete this entry?')">
                                    @csrf @method('DELETE')
                                    <button class="icon-button" type="submit" title="Delete" style="background:none;border:none;cursor:pointer;padding:0.35rem;">
                                        <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:#ef4444;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" aria-hidden="true"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6M14 11v6"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="padding:1rem 1.5rem;">
            {{ $entries->links() }}
        </div>
    @endif
</section>
@endsection
