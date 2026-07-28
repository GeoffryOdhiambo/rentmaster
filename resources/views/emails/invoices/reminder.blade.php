<x-mail::message>
# {{ optional(optional($invoice->resident)->business)->name ?? config('app.name', 'RentalMaster') }} Invoice {{ $invoice->number }}

Hello {{ $resident->name }},

This is a friendly reminder that your invoice for **KES {{ number_format($invoice->total, 2) }}** was issued on {{ optional($invoice->issue_date)->format('d M Y') ?? 'N/A' }} and is due {{ optional($invoice->due_date)->format('d M Y') ?? 'soon' }}. The current balance is **KES {{ number_format($invoice->balance, 2) }}**.

@component('mail::panel')
@foreach ($invoice->items as $item)
- {{ $item->description }} — KES {{ number_format($item->line_total, 2) }}
@endforeach
@endcomponent

You can complete payment using your usual method (Paybill/Bank/MPesa) and share the reference so we can issue a receipt.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
