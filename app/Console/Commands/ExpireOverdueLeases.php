<?php

namespace App\Console\Commands;

use App\Models\Lease;
use App\Models\PropertyUnit;
use Illuminate\Console\Command;

class ExpireOverdueLeases extends Command
{
    protected $signature = 'leases:expire-overdue {--dry-run : List what would be changed without saving}';

    protected $description = 'Mark active leases past their end_date as expired and free the linked unit.';

    public function handle(): int
    {
        $query = Lease::with('unit')
            ->whereIn('status', ['active', 'renewed'])
            ->whereNotNull('end_date')
            ->where('end_date', '<', now()->toDateString());

        $leases = $query->get();

        if ($leases->isEmpty()) {
            $this->info('No overdue leases found.');
            return Command::SUCCESS;
        }

        $isDryRun = (bool) $this->option('dry-run');

        foreach ($leases as $lease) {
            $this->line(sprintf(
                '%s lease #%d (resident_id=%d, unit=%s, end_date=%s)',
                $isDryRun ? '[dry-run]' : 'Expiring',
                $lease->id,
                $lease->resident_id,
                $lease->unit?->unit_number ?? 'N/A',
                $lease->end_date,
            ));

            if (! $isDryRun) {
                $lease->update(['status' => 'expired']);

                // Free the unit only if no other active lease or direct resident covers it
                $unit = $lease->unit;
                if ($unit) {
                    $stillOccupied = $unit->resident()->exists()
                        || Lease::where('unit_id', $unit->id)
                            ->whereIn('status', ['active', 'renewed'])
                            ->exists();

                    if (! $stillOccupied) {
                        $unit->update(['occupancy_status' => PropertyUnit::STATUS_VACANT]);
                    }
                }
            }
        }

        $this->info(sprintf(
            '%s %d overdue lease%s.',
            $isDryRun ? 'Would expire' : 'Expired',
            $leases->count(),
            $leases->count() === 1 ? '' : 's'
        ));

        return Command::SUCCESS;
    }
}
