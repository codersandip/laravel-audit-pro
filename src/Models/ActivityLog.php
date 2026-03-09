<?php

namespace Codersandip\AuditPro\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'event',
        'description',
        'subject_type',
        'subject_id',
        'subject_label',
        'causer_id',
        'causer_type',
        'causer_name',
        'causer_email',
        'old_values',
        'new_values',
        'changed_fields',
        'ip_address',
        'user_agent',
        'device',
        'browser',
        'platform',
        'url',
        'method',
        'extra',
        'batch_uuid',
    ];

    protected $casts = [
        'old_values'     => 'array',
        'new_values'     => 'array',
        'changed_fields' => 'array',
        'extra'          => 'array',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->setTable(config('audit-pro.table', 'activity_logs'));

        if ($connection = config('audit-pro.connection')) {
            $this->setConnection($connection);
        }
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function subject(): MorphTo
    {
        return $this->morphTo('subject');
    }

    public function causer(): MorphTo
    {
        return $this->morphTo('causer');
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeEvent(Builder $query, string $event): Builder
    {
        return $query->where('event', $event);
    }

    public function scopeForSubject(Builder $query, string $subjectType, ?int $subjectId = null): Builder
    {
        $query->where('subject_type', $subjectType);

        if ($subjectId !== null) {
            $query->where('subject_id', $subjectId);
        }

        return $query;
    }

    public function scopeForCauser(Builder $query, int $causerId, ?string $causerType = null): Builder
    {
        $query->where('causer_id', $causerId);

        if ($causerType) {
            $query->where('causer_type', $causerType);
        }

        return $query;
    }

    public function scopeDateRange(Builder $query, ?string $from, ?string $to): Builder
    {
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query;
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('description', 'like', "%{$term}%")
              ->orWhere('subject_type', 'like', "%{$term}%")
              ->orWhere('causer_name', 'like', "%{$term}%")
              ->orWhere('causer_email', 'like', "%{$term}%")
              ->orWhere('ip_address', 'like', "%{$term}%");
        });
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    public function getSubjectClassNameAttribute(): string
    {
        return class_basename($this->subject_type);
    }

    public function getEventBadgeColorAttribute(): string
    {
        return match($this->event) {
            'created'  => 'success',
            'updated'  => 'primary',
            'deleted'  => 'danger',
            'restored' => 'warning',
            default    => 'secondary',
        };
    }
}
