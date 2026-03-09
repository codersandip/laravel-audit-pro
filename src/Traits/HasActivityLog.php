<?php

namespace Codersandip\AuditPro\Traits;

use Codersandip\AuditPro\Observers\ActivityObserver;

/**
 * HasActivityLog Trait
 *
 * Add this trait to any Eloquent model you want to audit.
 *
 * Usage:
 *   class Order extends Model
 *   {
 *       use HasActivityLog;
 *
 *       protected array $auditExclude = ['secret_field'];
 *       protected array $auditInclude = ['status', 'total'];
 *       public static bool $auditingDisabled = false;
 *   }
 */
trait HasActivityLog
{
    public static function bootHasActivityLog(): void
    {
        static::observe(ActivityObserver::class);
    }

    public static function isAuditingDisabled(): bool
    {
        return isset(static::$auditingDisabled) && static::$auditingDisabled === true;
    }

    public static function disableAuditing(): void
    {
        static::$auditingDisabled = true;
    }

    public static function enableAuditing(): void
    {
        static::$auditingDisabled = false;
    }

    public static function withoutAuditing(callable $callback): mixed
    {
        static::disableAuditing();

        try {
            return $callback();
        } finally {
            static::enableAuditing();
        }
    }

    public function getAuditExcludeFields(): array
    {
        return $this->auditExclude ?? [];
    }

    public function getAuditIncludeFields(): array
    {
        return $this->auditInclude ?? [];
    }

    public function activityLogs()
    {
        return \Codersandip\AuditPro\Models\ActivityLog::query()
            ->where('subject_type', static::class)
            ->where('subject_id', $this->getKey())
            ->latest()
            ->get();
    }

    public function getActivityLogDescription(string $event): ?string
    {
        return null;
    }
}
