@extends('layouts.app')

@section('title', 'Invoices - EstateAdmin')
@section('page-breadcrumb', 'Invoices / Overview')
@section('page-title', 'Invoices')
@section('page-subtitle', 'Invoices are either pending (unpaid) or closed (settled).')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 style="margin:0;">Pending & closed invoices</h2>
                <p class="muted">Stay on top of balances and due dates.</p>
            </div>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:flex-end;">
                @if (! empty($selectedResident))
                    <div class="tag" style="background:#eef2ff;color:#3730a3;">
                        Resident: {{ $selectedResident->name }}
                    </div>
                @endif
                <form method="GET" action="{{ route('invoices.index') }}" style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:flex-end;">
                    @if (! empty($selectedResident))
                        <input type="hidden" name="resident_id" value="{{ $selectedResident->id }}">
                    @endif
                    <label style="display:grid;gap:0.25rem;">
                        <span class="muted" style="font-size:0.85rem;">Service charge</span>
                        <select name="service_charge_id" onchange="this.form.submit()" style="min-width:14rem;">
                            <option value="">All service charges</option>
                            @foreach ($charges as $charge)
                                <option value="{{ $charge->id }}" @selected((string) $selectedChargeId === (string) $charge->id)>
                                    {{ $charge->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_charge_id') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    <label style="display:grid;gap:0.25rem;">
                        <span class="muted" style="font-size:0.85rem;">Status</span>
                        <select name="status" onchange="this.form.submit()" style="min-width:10rem;">
                            <option value="">All statuses</option>
                            @foreach ($statusOptions as $value => $label)
                                <option value="{{ $value }}" @selected((string) $selectedStatus === (string) $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <span class="muted" style="color:#b91c1c;">{{ $message }}</span> @enderror
                    </label>
                    @if (! empty($showClear))
                        <a class="btn btn-secondary" href="{{ route('invoices.index') }}">Clear</a>
                    @endif
                </form>
                <a class="btn btn-secondary" href="{{ route('charges.index') }}">Service charges</a>
                <a class="btn btn-primary" href="{{ route('invoices.create') }}">Create invoice</a>
            </div>
        </div>

        @if ($invoices->isEmpty())
            <p class="empty-state">
                @if (! empty($showClear))
                    No invoices found for those filters.
                @else
                    No invoices have been generated yet.
                @endif
            </p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Number</th>
                            <th>Resident</th>
                            <th>Issue date</th>
                            <th>Due date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr>
                                 <td data-label="Number"><a href="{{ route('invoices.show', $invoice) }}" style="text-decoration:none;color:#1d4ed8;">{{ $invoice->number }}</a></td>
                                 <td data-label="Resident">
                                     @if ($invoice->resident)
                                         <a href="{{ route('residents.show', $invoice->resident) }}" style="text-decoration:none;color:inherit;">
                                             {{ $invoice->resident->name }}
                                         </a>
                                     @else
                                         —
                                     @endif
                                 </td>
                                 <td data-label="Issue date">{{ optional($invoice->issue_date)->format('d M Y') ?? '-' }}</td>
                                 <td data-label="Due date">{{ optional($invoice->due_date)->format('d M Y') ?? '-' }}</td>
                                 <td data-label="Status">{{ ucfirst($invoice->status) }}</td>
                                 <td data-label="Total">KES {{ number_format($invoice->total, 2) }}</td>
                                <td data-label="Balance">KES {{ number_format($invoice->balance, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
