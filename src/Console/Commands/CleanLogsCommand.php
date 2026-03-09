<?php

namespace Codersandip\AuditPro\Console\Commands;

use Illuminate\Console\Command;
use Codersandip\AuditPro\Models\ActivityLog;

/**
 * Artisan command to prune old activity logs.
 *
 * Usage:
 *   php artisan audit-pro:clean
 *   php artisan audit-pro:clean --days=30
 */
class CleanLogsCommand extends Command
{
    protected $signature   = 'audit-pro:clean {--days= : Number of days to retain (overrides config)}';
    protected $description = 'Delete old activity logs based on retention policy.';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?? config('audit-pro.retention_days'));

        if (! $days) {
            $this->warn('No retention days configured. Set AUDIT_PRO_RETENTION in .env or pass --days=N.');
            return self::FAILURE;
        }

        $cutoff = now()->subDays($days);
        $count  = ActivityLog::where('created_at', '<', $cutoff)->count();

        if ($count === 0) {
            $this->info('No logs older than ' . $days . ' days found.');
            return self::SUCCESS;
        }

        if (! $this->confirm("This will permanently delete {$count} log(s) older than {$days} days. Continue?", false)) {
            $this->info('Aborted.');
            return self::FAILURE;
        }

        ActivityLog::where('created_at', '<', $cutoff)->delete();

        $this->info("✓ Deleted {$count} log record(s) older than {$days} days.");

        return self::SUCCESS;
    }
}
