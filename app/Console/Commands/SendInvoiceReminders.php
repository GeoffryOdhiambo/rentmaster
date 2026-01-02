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
    protected $signature = 'invoices:send-reminders {--days=3 : How many days before due date to send reminders} {--overdue-only : Only invoices past due date}';

    protected $description = 'Email/log reminders for invoices that are due soon.';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $targetDate = Carbon::now()->addDays($days)->toDateString();
        $overdueOnly = (bool) $this->option('overdue-only');

        $invoices = Invoice::with('resident', 'items')
            ->whereNotIn('status', ['paid', 'closed'])
            ->where('balance', '>', 0)
            ->when($overdueOnly, fn ($q) => $q->where('due_date', '<', now()->toDateString()))
            ->when(! $overdueOnly, fn ($q) => $q->where('due_date', '<=', $targetDate))
            ->whereHas('business', function ($query) {
                $query->where('status', 'active')
                    ->orWhere(function ($trial) {
                        $trial
                            ->where('status', 'trial')
                            ->where(function ($dates) {
                                $dates->whereNull('trial_ends_at')->orWhere('trial_ends_at', '>=', now());
                            });
                    });
            })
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
