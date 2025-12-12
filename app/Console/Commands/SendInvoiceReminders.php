<?php

namespace App\Console\Commands;

use App\Mail\InvoiceReminderMail;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendInvoiceReminders extends Command
{
    protected $signature = 'invoices:send-reminders {--days=3 : How many days before due date to send reminders}';

    protected $description = 'Email/log reminders for invoices that are due soon.';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $targetDate = Carbon::now()->addDays($days)->toDateString();

        $invoices = Invoice::with('resident', 'items')
            ->where('status', '!=', 'paid')
            ->where('due_date', '<=', $targetDate)
            ->get();

        if ($invoices->isEmpty()) {
            $this->info('No invoices need reminders today.');
            return Command::SUCCESS;
        }

        foreach ($invoices as $invoice) {
            $resident = $invoice->resident;
            if (!$resident || empty($resident->email)) {
                Log::info("Invoice {$invoice->number} reminder skipped (no email).");
                continue;
            }

            Mail::to($resident->email)->queue(new InvoiceReminderMail($invoice));
            $this->info("Reminder queued for invoice {$invoice->number} ({$resident->email}).");
        }

        return Command::SUCCESS;
    }
}
