<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->number }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 13px;
            color: #1e293b;
            background: #f1f5f9;
            padding: 2rem;
        }

        .page {
            max-width: 780px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        /* TOP HEADER BAND */
        .inv-header {
            background: #0f172a;
            padding: 2rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
        }
        .inv-header .brand { color: #fff; }
        .inv-header .brand .biz-name {
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .inv-header .brand .biz-sub {
            font-size: 0.78rem;
            color: #94a3b8;
            margin-top: 0.2rem;
        }
        .inv-header .inv-title { text-align: right; color: #fff; }
        .inv-header .inv-title .inv-label {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #64748b;
        }
        .inv-header .inv-title .inv-number {
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }
        .inv-header .inv-title .inv-dates {
            font-size: 0.78rem;
            color: #94a3b8;
            margin-top: 0.4rem;
            line-height: 1.7;
        }

        /* STATUS BAND */
        .status-band {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 2.5rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .status-badge {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            padding: 0.3rem 0.85rem;
            border-radius: 999px;
        }
        .status-badge.pending  { background: #fef3c7; color: #92400e; }
        .status-badge.closed   { background: #d1fae5; color: #065f46; }
        .status-band .payment-note {
            font-size: 0.78rem;
            color: #64748b;
        }

        /* BODY */
        .inv-body { padding: 2rem 2.5rem; }

        /* BILL TO + DETAILS GRID */
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .meta-block .meta-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            margin-bottom: 0.4rem;
        }
        .meta-block .meta-name {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
        }
        .meta-block .meta-sub {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 0.15rem;
            line-height: 1.6;
        }

        /* LINE ITEMS TABLE */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }
        .items-table thead tr {
            background: #0f172a;
        }
        .items-table thead th {
            padding: 0.65rem 0.9rem;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #94a3b8;
            text-align: left;
        }
        .items-table thead th:last-child { text-align: right; }
        .items-table tbody tr { border-bottom: 1px solid #f1f5f9; }
        .items-table tbody tr:last-child { border-bottom: none; }
        .items-table tbody td {
            padding: 0.75rem 0.9rem;
            font-size: 0.85rem;
            color: #334155;
        }
        .items-table tbody td:last-child {
            text-align: right;
            font-weight: 600;
            color: #0f172a;
        }
        .items-table tbody td.qty,
        .items-table tbody td.unit-price { color: #64748b; }

        /* ADJUSTMENTS */
        .adj-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #94a3b8;
            margin-bottom: 0.5rem;
        }
        .adj-table { width: 100%; border-collapse: collapse; margin-bottom: 1.5rem; }
        .adj-table td {
            padding: 0.5rem 0.9rem;
            font-size: 0.82rem;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
        }
        .adj-table td:last-child { text-align: right; font-weight: 600; }

        /* TOTALS */
        .totals-block {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 2rem;
        }
        .totals-inner {
            min-width: 240px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 0.6rem 1rem;
            font-size: 0.85rem;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-row:last-child { border-bottom: none; }
        .totals-row.balance {
            background: #0f172a;
            color: #fff;
            font-weight: 700;
            font-size: 0.95rem;
        }
        .totals-row.balance span:last-child { color: #34d399; }

        /* NOTES */
        .notes-block {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 6px;
            padding: 0.85rem 1rem;
            font-size: 0.82rem;
            color: #78350f;
            margin-bottom: 1.5rem;
        }
        .notes-block strong { color: #92400e; }

        /* FOOTER */
        .inv-footer {
            border-top: 1px solid #f1f5f9;
            padding: 1rem 2.5rem;
            font-size: 0.75rem;
            color: #94a3b8;
            text-align: center;
        }

        /* PRINT BUTTON */
        .print-btn-wrap { text-align: center; margin-bottom: 1.5rem; }
        .print-btn {
            background: #0f172a;
            color: #fff;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .page { box-shadow: none; border-radius: 0; }
            .print-btn-wrap { display: none; }
        }
    </style>
</head>
<body>
    @include('partials.logout')

    @php
        $business        = optional($invoice->resident)->business;
        $businessName    = $business->name ?? config('app.name', 'RentalMaster');
        $paybill         = trim((string) ($business?->mpesa_paybill_number ?? ''));
        $accountRef      = $business?->paymentAccountReference($invoice->resident);
        $paymentParts    = [];
        if ($paybill !== '') $paymentParts[] = 'Paybill: ' . $paybill;
        if ($accountRef)     $paymentParts[] = 'Account: ' . $accountRef;
        $paymentNote = ! empty($paymentParts) ? implode('  ·  ', $paymentParts) : 'Contact us for payment details.';
        $statusColor  = $invoice->status === 'closed' ? 'closed' : 'pending';
        $statusLabel  = ucfirst($invoice->status ?? 'pending');
        $resident     = $invoice->resident;
        $unit         = $resident->unit ?? $resident->leases()->latest()->first()?->unit ?? null;
        $unitLabel    = $unit ? ($unit->property?->property_type === 'estate' ? 'Plot ' : 'Unit ') . $unit->unit_number : ($resident->plot_number ? 'Plot ' . $resident->plot_number : null);
        $itemsTotal   = $invoice->items->sum('line_total');
    @endphp

    <div class="print-btn-wrap">
        <button class="print-btn" onclick="window.print()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print Invoice
        </button>
    </div>

    <div class="page">

        {{-- HEADER --}}
        <div class="inv-header">
            <div class="brand">
                <div class="biz-name">{{ $businessName }}</div>
                @if($business?->location)
                <div class="biz-sub">{{ $business->location }}</div>
                @endif
                @if($paybill)
                <div class="biz-sub" style="margin-top:0.5rem;">M-Pesa Paybill: <strong style="color:#fff;">{{ $paybill }}</strong></div>
                @endif
            </div>
            <div class="inv-title">
                <div class="inv-label">Invoice</div>
                <div class="inv-number">{{ $invoice->number }}</div>
                <div class="inv-dates">
                    Issued: {{ optional($invoice->issue_date)->format('d M Y') ?? '—' }}<br>
                    Due: {{ optional($invoice->due_date)->format('d M Y') ?? '—' }}
                </div>
            </div>
        </div>

        {{-- STATUS BAND --}}
        <div class="status-band">
            <span class="status-badge {{ $statusColor }}">{{ $statusLabel }}</span>
            <span class="payment-note">{{ $paymentNote }}</span>
        </div>

        <div class="inv-body">

            {{-- BILL TO + ACCOUNT --}}
            <div class="meta-grid">
                <div class="meta-block">
                    <div class="meta-label">Bill To</div>
                    <div class="meta-name">{{ $resident->name }}</div>
                    <div class="meta-sub">
                        @if($unitLabel) {{ $unitLabel }}<br>@endif
                        @if($resident->mobile_number) {{ $resident->mobile_number }}<br>@endif
                        @if($resident->email) {{ $resident->email }}@endif
                    </div>
                </div>
                <div class="meta-block" style="text-align:right;">
                    <div class="meta-label">Invoice Details</div>
                    <div class="meta-sub">
                        <strong style="color:#0f172a;">Number:</strong> {{ $invoice->number }}<br>
                        <strong style="color:#0f172a;">Issued:</strong> {{ optional($invoice->issue_date)->format('d M Y') ?? '—' }}<br>
                        <strong style="color:#0f172a;">Due:</strong> {{ optional($invoice->due_date)->format('d M Y') ?? '—' }}<br>
                        @if($accountRef)<strong style="color:#0f172a;">Account Ref:</strong> {{ $accountRef }}@endif
                    </div>
                </div>
            </div>

            {{-- LINE ITEMS --}}
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width:50%;">Description</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                    <tr>
                        <td>{{ $item->description }}</td>
                        <td class="qty">{{ number_format((float)$item->quantity, 2) }}</td>
                        <td class="unit-price">KES {{ number_format((float)$item->unit_price, 2) }}</td>
                        <td>KES {{ number_format((float)$item->line_total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- ADJUSTMENTS --}}
            @if ($invoice->adjustments->isNotEmpty())
            <div class="adj-label">Adjustments</div>
            <table class="adj-table">
                @foreach ($invoice->adjustments as $adj)
                <tr>
                    <td>{{ \App\Models\InvoiceAdjustment::TYPES[$adj->type]['label'] ?? ucfirst($adj->type) }}{{ $adj->description ? ' — ' . $adj->description : '' }}</td>
                    <td>{{ optional($adj->applied_on)->format('d M Y') ?? '—' }}</td>
                    <td>KES {{ number_format((float)$adj->amount, 2) }}</td>
                </tr>
                @endforeach
            </table>
            @endif

            {{-- TOTALS --}}
            <div class="totals-block">
                <div class="totals-inner">
                    <div class="totals-row">
                        <span>Items total</span>
                        <span>KES {{ number_format($itemsTotal, 2) }}</span>
                    </div>
                    @if ($invoice->adjustments->isNotEmpty())
                    @php $adjTotal = $invoice->adjustments->sum('amount'); @endphp
                    <div class="totals-row">
                        <span>Adjustments</span>
                        <span>KES {{ number_format($adjTotal, 2) }}</span>
                    </div>
                    @endif
                    @if(($invoice->tax_rate ?? 0) > 0)
                    <div class="totals-row">
                        <span>Subtotal</span>
                        <span>KES {{ number_format($itemsTotal + ($invoice->adjustments->sum('amount') ?? 0), 2) }}</span>
                    </div>
                    <div class="totals-row">
                        <span>{{ $invoice->business->tax_name ?? 'Tax' }} ({{ $invoice->tax_rate }}%)</span>
                        <span>KES {{ number_format($invoice->tax_amount, 2) }}</span>
                    </div>
                    @endif
                    <div class="totals-row">
                        <span>Invoice total</span>
                        <span>KES {{ number_format($invoice->total, 2) }}</span>
                    </div>
                    @if ($invoice->payments->isNotEmpty() ?? false)
                    @php $paid = $invoice->payments->sum('amount'); @endphp
                    <div class="totals-row">
                        <span>Amount paid</span>
                        <span style="color:#10b981;">- KES {{ number_format($paid, 2) }}</span>
                    </div>
                    @endif
                    <div class="totals-row balance">
                        <span>Balance Due</span>
                        <span>KES {{ number_format($invoice->balance, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- NOTES --}}
            @if ($invoice->notes)
            <div class="notes-block">
                <strong>Note:</strong> {{ $invoice->notes }}
            </div>
            @endif

        </div>

        {{-- FOOTER --}}
        <div class="inv-footer">
            Thank you for your prompt payment &nbsp;·&nbsp; {{ $businessName }}
            @if($paybill) &nbsp;·&nbsp; M-Pesa Paybill: {{ $paybill }}{{ $accountRef ? ', Account: ' . $accountRef : '' }} @endif
        </div>

    </div>
</body>
</html>
