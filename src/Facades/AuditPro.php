<?php

namespace Codersandip\AuditPro\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static void log(string $event, object $subject, array $oldValues = [], array $newValues = [], ?string $description = null, array $extra = [])
 * @method static string startBatch()
 * @method static void endBatch()
 * @method static string|null getBatchUuid()
 *
 * @see \Codersandip\AuditPro\AuditLogger
 */
class AuditPro extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'audit-pro';
    }
}
