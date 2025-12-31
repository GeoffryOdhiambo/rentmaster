<?php

namespace App\Console\Commands;

use App\Models\MpesaTransaction;
use App\Support\Mpesa\MpesaStkQueryService;
use Illuminate\Console\Command;

class QueryMpesaStkTransactions extends Command
{
    protected $signature = 'mpesa:query-stk {--business_id=} {--transaction_id=} {--limit=200}';

    protected $description = 'Query pending M-Pesa STK transactions and settle invoices/subscriptions when successful.';

    public function handle(MpesaStkQueryService $service): int
    {
        $query = MpesaTransaction::query()
            ->withoutGlobalScopes()
            ->where('status', MpesaTransaction::STATUS_PENDING)
            ->whereNotNull('checkout_request_id')
            ->orderByDesc('id');

        if ($this->option('business_id')) {
            $query->where('business_id', (int) $this->option('business_id'));
        }

        if ($this->option('transaction_id')) {
            $query->whereKey((int) $this->option('transaction_id'));
        }

        $limit = (int) $this->option('limit');
        if ($limit <= 0) {
            $limit = 200;
        }

        $transactions = $query->limit($limit)->get();
        if ($transactions->isEmpty()) {
            $this->info('No pending STK transactions to query.');
            return self::SUCCESS;
        }

        $success = 0;
        $failed = 0;
        foreach ($transactions as $transaction) {
            $this->line(sprintf('Querying #%d %s (%s, KES %s)', $transaction->id, $transaction->trans_id, $transaction->checkout_request_id, $transaction->amount));

            $response = $service->queryAndSettle($transaction);
            if (($response['status'] ?? null) === 'success') {
                $success++;
                continue;
            }

            $failed++;
            $this->warn($response['message'] ?? 'Query failed.');
        }

        $this->info(sprintf('Done. %d success, %d failed.', $success, $failed));

        return self::SUCCESS;
    }
}

