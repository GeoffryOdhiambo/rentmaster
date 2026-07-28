<?php

namespace App\Console\Commands;

use App\Models\SubscriptionInvoice;
use App\Support\Billing\SubscriptionPaymentService;
use App\Support\Zivo\ZivoPayClient;
use Illuminate\Console\Command;

class PollZivoPaySubscriptionInvoices extends Command
{
    protected $signature = 'zivopay:poll-invoices {--limit=200}';

    protected $description = 'Poll ZivoPay for subscription invoice payment status and settle newly paid invoices.';

    public function handle(SubscriptionPaymentService $service): int
    {
        $limit = (int) $this->option('limit');
        if ($limit <= 0) {
            $limit = 200;
        }

        $invoices = SubscriptionInvoice::query()
            ->withoutGlobalScopes()
            ->where('status', SubscriptionInvoice::STATUS_ISSUED)
            ->whereNotNull('zivo_invoice_number')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        if ($invoices->isEmpty()) {
            $this->info('No open ZivoPay subscription invoices to poll.');
            return self::SUCCESS;
        }

        $settled = 0;
        $failed = 0;

        foreach ($invoices as $invoice) {
            $response = ZivoPayClient::getInvoiceStatus($invoice->zivo_invoice_number);

            if (($response['status'] ?? null) !== 'success') {
                $failed++;
                $this->warn(sprintf('Invoice %s: %s', $invoice->zivo_invoice_number, $response['message'] ?? 'query failed'));
                continue;
            }

            $data = $response['data'] ?? [];
            $paidAmount = (float) ($data['paid_amount'] ?? 0);
            $alreadyRecorded = (float) $invoice->amount - (float) $invoice->balance;
            $delta = $paidAmount - $alreadyRecorded;

            if ($delta <= 0) {
                continue;
            }

            $service->recordPayment(
                invoice: $invoice,
                amount: $delta,
                reference: $data['invoice_number'] ?? $invoice->zivo_invoice_number,
                method: 'ZivoPay',
                providerMeta: ['zivo_invoice_number' => $invoice->zivo_invoice_number, 'zivo_status' => $data['status'] ?? null],
            );

            $settled++;
            $this->line(sprintf('Invoice %s settled (KES %s).', $invoice->zivo_invoice_number, number_format($delta, 2)));
        }

        $this->info(sprintf('Done. %d settled, %d failed.', $settled, $failed));

        return self::SUCCESS;
    }
}
