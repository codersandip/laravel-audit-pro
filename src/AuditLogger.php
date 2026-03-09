<?php

namespace Codersandip\AuditPro;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Codersandip\AuditPro\Jobs\LogActivityJob;
use Codersandip\AuditPro\Models\ActivityLog;

class AuditLogger
{
    protected array $config;
    protected ?string $batchUuid = null;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Log an activity event.
     *
     * @param  string      $event        The event name (created, updated, deleted …)
     * @param  object      $subject      The model that was affected
     * @param  array       $oldValues    State before the change
     * @param  array       $newValues    State after the change
     * @param  string|null $description  Optional human-readable description
     * @param  array       $extra        Any extra metadata
     */
    public function log(
        string $event,
        object $subject,
        array $oldValues = [],
        array $newValues = [],
        ?string $description = null,
        array $extra = []
    ): void {
        if (! $this->config['enabled']) {
            return;
        }

        if (! in_array($event, $this->config['events'], true)) {
            return;
        }

        $payload = $this->buildPayload($event, $subject, $oldValues, $newValues, $description, $extra);

        if ($this->config['queue']['enabled']) {
            LogActivityJob::dispatch($payload)
                ->onConnection($this->config['queue']['connection'])
                ->onQueue($this->config['queue']['name']);
        } else {
            ActivityLog::create($payload);
        }
    }

    /**
     * Build the payload array for persistence.
     */
    protected function buildPayload(
        string $event,
        object $subject,
        array $oldValues,
        array $newValues,
        ?string $description,
        array $extra
    ): array {
        $causer        = $this->resolveCauser();
        $requestData   = $this->resolveRequest();
        $changedFields = $this->resolveChangedFields($oldValues, $newValues);

        return [
            'event'          => $event,
            'description'    => $description ?? $this->buildDescription($event, $subject),
            'subject_type'   => get_class($subject),
            'subject_id'     => $subject->getKey(),
            'subject_label'  => $this->resolveSubjectLabel($subject),
            'causer_id'      => $causer['id'],
            'causer_type'    => $causer['type'],
            'causer_name'    => $causer['name'],
            'causer_email'   => $causer['email'],
            'old_values'     => $oldValues ?: null,
            'new_values'     => $newValues ?: null,
            'changed_fields' => $changedFields ?: null,
            'ip_address'     => $requestData['ip'],
            'user_agent'     => $requestData['user_agent'],
            'device'         => $requestData['device'],
            'browser'        => $requestData['browser'],
            'platform'       => $requestData['platform'],
            'url'            => $requestData['url'],
            'method'         => $requestData['method'],
            'extra'          => $extra ?: null,
            'batch_uuid'     => $this->batchUuid,
        ];
    }

    /**
     * Resolve the current authenticated user.
     */
    protected function resolveCauser(): array
    {
        $guard = $this->config['auth_guard'];
        $user  = auth($guard)->user();

        if (! $user) {
            return ['id' => null, 'type' => null, 'name' => null, 'email' => null];
        }

        return [
            'id'    => $user->getKey(),
            'type'  => get_class($user),
            'name'  => $user->name ?? ($user->first_name ?? null),
            'email' => $user->email ?? null,
        ];
    }

    /**
     * Resolve request metadata (IP, device, browser, OS).
     */
    protected function resolveRequest(): array
    {
        if (! app()->bound('request') || ! ($request = app('request')) instanceof Request) {
            return $this->emptyRequest();
        }

        $data = [
            'ip'         => $this->config['request']['ip'] ? $request->ip() : null,
            'user_agent' => $this->config['request']['user_agent'] ? $request->userAgent() : null,
            'device'     => null,
            'browser'    => null,
            'platform'   => null,
            'url'        => $request->fullUrl(),
            'method'     => $request->method(),
        ];

        // Parse device info using jenssegers/agent
        if (class_exists(\Jenssegers\Agent\Agent::class)) {
            $agent = new \Jenssegers\Agent\Agent();
            $agent->setUserAgent($request->userAgent());

            if ($this->config['request']['device']) {
                $data['device'] = $agent->isMobile() ? 'mobile' : ($agent->isTablet() ? 'tablet' : 'desktop');
            }
            if ($this->config['request']['browser']) {
                $data['browser'] = $agent->browser() ?: null;
            }
            if ($this->config['request']['platform']) {
                $data['platform'] = $agent->platform() ?: null;
            }
        }

        return $data;
    }

    protected function emptyRequest(): array
    {
        return ['ip' => null, 'user_agent' => null, 'device' => null,
                'browser' => null, 'platform' => null, 'url' => null, 'method' => null];
    }

    /**
     * Diff old and new values to find only changed fields.
     */
    protected function resolveChangedFields(array $old, array $new): array
    {
        $changed = [];

        foreach ($new as $key => $value) {
            if (! array_key_exists($key, $old) || $old[$key] !== $value) {
                $changed[] = $key;
            }
        }

        return $changed;
    }

    /**
     * Try to get a human-readable label for the subject model.
     */
    protected function resolveSubjectLabel(object $subject): ?string
    {
        foreach (['name', 'title', 'label', 'email', 'slug'] as $field) {
            if (isset($subject->{$field})) {
                return (string) $subject->{$field};
            }
        }

        return null;
    }

    /**
     * Build a human-readable description from event + subject class.
     */
    protected function buildDescription(string $event, object $subject): string
    {
        $model = class_basename($subject);
        return ucfirst($event) . ' ' . $model . ' #' . $subject->getKey();
    }

    /**
     * Start a batch – group related events under one UUID.
     */
    public function startBatch(): string
    {
        $this->batchUuid = (string) Str::uuid();
        return $this->batchUuid;
    }

    /**
     * End the current batch.
     */
    public function endBatch(): void
    {
        $this->batchUuid = null;
    }

    /**
     * Get the current batch UUID.
     */
    public function getBatchUuid(): ?string
    {
        return $this->batchUuid;
    }
}
