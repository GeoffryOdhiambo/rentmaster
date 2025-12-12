<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->number }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; margin: 2rem; color: #111; }
        .header { display:flex; justify-content:space-between; align-items:flex-start; }
        h1 { margin:0; }
        table { width:100%; border-collapse:collapse; margin-top:1.5rem; }
        th,td { padding:0.6rem; border-bottom:1px solid #ddd; text-align:left; }
        thead { background:#f1f5f9; }
        .totals { text-align:right; margin-top:1rem; }
        .totals div { margin-bottom:0.3rem; }
        @media print { button { display:none; } body { margin:0.5in; } }
    </style>
</head>
<body>
    @include('partials.logout')
    <button onclick="window.print()" style="margin-bottom:1rem;">Print invoice</button>
    <div class="header">
        <div>
            <h1>Invoice {{ $invoice->number }}</h1>
            <div>Issue: {{ optional($invoice->issue_date)->format('d M Y') ?? '—' }}</div>
            <div>Due: {{ optional($invoice->due_date)->format('d M Y') ?? '—' }}</div>
        </div>
        <div style="text-align:right;">
            <strong>Migaa Residents Association</strong><br>
            Paybill 522522<br>
            Account 1286471370
        </div>
    </div>

    <p><strong>Bill to:</strong> {{ $invoice->resident->name }} (Plot {{ $invoice->resident->plot_number ?? 'N/A' }})</p>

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
                    <td>{{ $item->description }}</td>
                    <td>{{ number_format($item->quantity, 2) }}</td>
                    <td>KES {{ number_format($item->unit_price, 2) }}</td>
                    <td>KES {{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div><strong>Total:</strong> KES {{ number_format($invoice->total, 2) }}</div>
        <div><strong>Balance:</strong> KES {{ number_format($invoice->balance, 2) }}</div>
    </div>

    @if ($invoice->notes)
        <p><strong>Notes:</strong> {{ $invoice->notes }}</p>
    @endif
</body>
</html>
