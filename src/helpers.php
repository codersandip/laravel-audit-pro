<?php

if (! function_exists('audit_log')) {
    /**
     * Log a manual activity event.
     */
    function audit_log(
        string $event,
        object $subject,
        array $oldValues = [],
        array $newValues = [],
        ?string $description = null,
        array $extra = []
    ): void {
        app(\Codersandip\AuditPro\AuditLogger::class)
            ->log($event, $subject, $oldValues, $newValues, $description, $extra);
    }
}

if (! function_exists('audit_batch')) {
    /**
     * Run a callback within an audit batch (all logs share a UUID).
     *
     * Usage:
     *   audit_batch(function() {
     *       $order->update(['status' => 'paid']);
     *       $invoice->update(['paid_at' => now()]);
     *   });
     */
    function audit_batch(callable $callback): void
    {
        $logger = app(\Codersandip\AuditPro\AuditLogger::class);
        $logger->startBatch();

        try {
            $callback();
        } finally {
            $logger->endBatch();
        }
    }
}

if (! function_exists('audit_logs_for')) {
    /**
     * Get all activity logs for a given model instance.
     *
     * @param  object $model  Any Eloquent model
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function audit_logs_for(object $model)
    {
        return \Codersandip\AuditPro\Models\ActivityLog::query()
            ->where('subject_type', get_class($model))
            ->where('subject_id', $model->getKey())
            ->latest()
            ->get();
    }
}
