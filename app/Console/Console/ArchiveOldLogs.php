<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ActivityLog;
use Carbon\Carbon;

class ArchiveOldLogs extends Command
{
    /**
     * Usage:
     *  php artisan logs:archive-old --days=30
     *  php artisan logs:archive-old --days=30 --purge=90
     */
    protected $signature = 'logs:archive-old
        {--days=30 : Archive (soft delete) active logs older than N days}
        {--purge= : Permanently delete archived logs older than M days}
        {--chunk=1000 : Process records per chunk for memory safety}';

    protected $description = 'Archive old activity logs (soft delete) and optionally purge very old archived logs';

    public function handle(): int
    {
        $days  = (int)$this->option('days');
        $purge = $this->option('purge'); // null or numeric string
        $chunk = max(100, (int)$this->option('chunk'));

        $this->info("== Activity Logs Maintenance ==");

        // 1) Archive (soft-delete) active logs older than N days
        $cutoff = Carbon::now()->subDays($days);
        $this->line("Archiving logs older than {$days} day(s) (created_at < {$cutoff}) ...");

        $archived = 0;

        ActivityLog::whereNull('deleted_at')
            ->where('created_at', '<', $cutoff)
            ->orderBy('id')
            ->chunkById($chunk, function ($rows) use (&$archived) {
                foreach ($rows as $row) {
                    $row->delete(); // Soft delete
                    $archived++;
                }
                $this->output->write('.');
            });

        $this->newLine();
        $this->info("Archived: {$archived}");

        // 2) Optional: purge (force delete) archived logs older than M days
        $purged = 0;
        if ($purge !== null && $purge !== '') {
            $purgeDays = (int)$purge;
            $purgeCut  = Carbon::now()->subDays($purgeDays);
            $this->line("Purging archived logs older than {$purgeDays} day(s) (deleted_at < {$purgeCut}) ...");

            ActivityLog::onlyTrashed()
                ->where('deleted_at', '<', $purgeCut)
                ->orderBy('id')
                ->chunkById($chunk, function ($rows) use (&$purged) {
                    foreach ($rows as $row) {
                        $row->forceDelete(); // Permanent
                        $purged++;
                    }
                    $this->output->write('.');
                });

            $this->newLine();
            $this->info("Purged: {$purged}");
        }

        $this->info('Done.');
        return self::SUCCESS;
    }
}
