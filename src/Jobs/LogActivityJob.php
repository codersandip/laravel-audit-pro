<?php

namespace Codersandip\AuditPro\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Codersandip\AuditPro\Models\ActivityLog;

/**
 * LogActivityJob
 *
 * Dispatched when queue support is enabled. Writes the log entry
 * asynchronously to keep API/web response times fast.
 */
class LogActivityJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $backoff = 10;

    public function __construct(protected array $payload)
    {
    }

    public function handle(): void
    {
        ActivityLog::create($this->payload);
    }

    public function failed(\Throwable $exception): void
    {
        logger()->error('[AuditPro] Failed to persist activity log', [
            'payload'   => $this->payload,
            'exception' => $exception->getMessage(),
        ]);
    }
}
