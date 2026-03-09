<?php

namespace Codersandip\AuditPro\Console\Commands;

use Illuminate\Console\Command;
use Codersandip\AuditPro\Models\ActivityLog;
use Codersandip\AuditPro\Services\ExportService;

/**
 * Artisan command to export logs to a local CSV file.
 *
 * Usage:
 *   php artisan audit-pro:export
 *   php artisan audit-pro:export --days=7 --event=deleted --path=/custom/path
 */
class ExportLogsCommand extends Command
{
    protected $signature = 'audit-pro:export
                            {--days=  : Only export logs from the last N days}
                            {--event= : Filter by event type (created/updated/deleted)}
                            {--path=  : Directory to save the file (defaults to storage/app)}';

    protected $description = 'Export activity logs to a CSV file.';

    public function __construct(protected ExportService $exportService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $query = ActivityLog::query()->latest();

        if ($days = $this->option('days')) {
            $query->where('created_at', '>=', now()->subDays((int) $days));
        }

        if ($event = $this->option('event')) {
            $query->event($event);
        }

        $maxRecords = config('audit-pro.export.max_records', 50000);
        $logs       = $query->limit($maxRecords)->get();

        if ($logs->isEmpty()) {
            $this->warn('No logs found matching the criteria.');
            return self::FAILURE;
        }

        $prefix   = config('audit-pro.export.filename_prefix', 'audit-log');
        $filename = $prefix . '_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $dir      = rtrim($this->option('path') ?? storage_path('app'), DIRECTORY_SEPARATOR);
        $path     = $dir . DIRECTORY_SEPARATOR . $filename;

        $handle = fopen($path, 'w');
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, ['ID','Event','Description','Model','Model ID','User Name','User Email','IP','Device','Changed Fields','Date']);

        foreach ($logs as $log) {
            fputcsv($handle, [
                $log->id,
                $log->event,
                $log->description,
                class_basename($log->subject_type),
                $log->subject_id,
                $log->causer_name,
                $log->causer_email,
                $log->ip_address,
                $log->device,
                is_array($log->changed_fields) ? implode(', ', $log->changed_fields) : '',
                $log->created_at?->format('Y-m-d H:i:s'),
            ]);
        }

        fclose($handle);

        $this->info("✓ Exported {$logs->count()} record(s) to: {$path}");

        return self::SUCCESS;
    }
}
