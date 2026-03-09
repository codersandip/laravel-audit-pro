<?php

namespace Codersandip\AuditPro\Observers;

use Illuminate\Database\Eloquent\Model;
use Codersandip\AuditPro\AuditLogger;

/**
 * ActivityObserver
 *
 * Intercepts Eloquent model lifecycle events and delegates to AuditLogger.
 */
class ActivityObserver
{
    protected AuditLogger $logger;

    public function __construct(AuditLogger $logger)
    {
        $this->logger = $logger;
    }

    public function created(Model $model): void
    {
        if ($this->isDisabled($model)) {
            return;
        }

        $this->logger->log(
            event: 'created',
            subject: $model,
            oldValues: [],
            newValues: $this->filterAttributes($model, $model->getAttributes()),
            description: $this->getDescription($model, 'created'),
        );
    }

    public function updated(Model $model): void
    {
        if ($this->isDisabled($model)) {
            return;
        }

        $dirty    = $model->getDirty();
        $original = $model->getOriginal();

        $filtered = $this->filterAttributes($model, $dirty);

        if (empty($filtered)) {
            return;
        }

        $oldValues = array_intersect_key($this->filterAttributes($model, $original), $filtered);

        $this->logger->log(
            event: 'updated',
            subject: $model,
            oldValues: $oldValues,
            newValues: $filtered,
            description: $this->getDescription($model, 'updated'),
        );
    }

    public function deleted(Model $model): void
    {
        if ($this->isDisabled($model)) {
            return;
        }

        $this->logger->log(
            event: 'deleted',
            subject: $model,
            oldValues: $this->filterAttributes($model, $model->getAttributes()),
            newValues: [],
            description: $this->getDescription($model, 'deleted'),
        );
    }

    public function restored(Model $model): void
    {
        if ($this->isDisabled($model)) {
            return;
        }

        $this->logger->log(
            event: 'restored',
            subject: $model,
            oldValues: [],
            newValues: $this->filterAttributes($model, $model->getAttributes()),
            description: $this->getDescription($model, 'restored'),
        );
    }

    protected function isDisabled(Model $model): bool
    {
        // Check if the DisableLogging middleware has flagged this request
        if (app()->bound('audit-pro.disabled') && app('audit-pro.disabled') === true) {
            return true;
        }

        // Check per-model static disable flag
        if (method_exists($model, 'isAuditingDisabled') && $model::isAuditingDisabled()) {
            return true;
        }

        return false;
    }

    protected function filterAttributes(Model $model, array $attributes): array
    {
        $globalExclude = config('audit-pro.exclude_fields', []);
        $modelExclude  = method_exists($model, 'getAuditExcludeFields') ? $model->getAuditExcludeFields() : [];
        $modelInclude  = method_exists($model, 'getAuditIncludeFields') ? $model->getAuditIncludeFields() : [];

        $exclude = array_merge($globalExclude, $modelExclude);

        $attributes = array_diff_key($attributes, array_flip($exclude));

        if (! empty($modelInclude)) {
            $attributes = array_intersect_key($attributes, array_flip($modelInclude));
        }

        return $attributes;
    }

    protected function getDescription(Model $model, string $event): ?string
    {
        if (method_exists($model, 'getActivityLogDescription')) {
            return $model->getActivityLogDescription($event);
        }

        return null;
    }
}
