<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enable / Disable Audit Logging
    |--------------------------------------------------------------------------
    | Set to false to globally disable all audit logging. Useful for testing.
    */
    'enabled' => env('AUDIT_PRO_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Database Connection
    |--------------------------------------------------------------------------
    | The database connection to use for storing activity logs.
    | Leave null to use the default application connection.
    */
    'connection' => env('AUDIT_PRO_CONNECTION', null),

    /*
    |--------------------------------------------------------------------------
    | Table Name
    |--------------------------------------------------------------------------
    */
    'table' => env('AUDIT_PRO_TABLE', 'activity_logs'),

    /*
    |--------------------------------------------------------------------------
    | Queue Support
    |--------------------------------------------------------------------------
    | Enable async logging via Laravel queues for better performance.
    | Set 'queue' to false to log synchronously.
    */
    'queue' => [
        'enabled'    => env('AUDIT_PRO_QUEUE', false),
        'connection' => env('AUDIT_PRO_QUEUE_CONNECTION', null), // null = default
        'name'       => env('AUDIT_PRO_QUEUE_NAME', 'audit-pro'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Models to Observe
    |--------------------------------------------------------------------------
    | List fully-qualified class names of models to automatically observe.
    | The HasActivityLog trait is an alternative per-model approach.
    |
    | Example: ['App\Models\User', 'App\Models\Order']
    */
    'observe_models' => [],

    /*
    |--------------------------------------------------------------------------
    | Events to Track
    |--------------------------------------------------------------------------
    | Which Eloquent events to track globally.
    */
    'events' => [
        'created',
        'updated',
        'deleted',
        'restored',  // SoftDeletes support
    ],

    /*
    |--------------------------------------------------------------------------
    | Fields to Exclude
    |--------------------------------------------------------------------------
    | These fields will never appear in before/after diffs.
    */
    'exclude_fields' => [
        'remember_token',
        'email_verified_at',
        'password',
        'updated_at',
        'created_at',
    ],

    /*
    |--------------------------------------------------------------------------
    | Route Configuration
    |--------------------------------------------------------------------------
    */
    'routes' => [
        'enabled'    => true,
        'prefix'     => env('AUDIT_PRO_ROUTE_PREFIX', 'audit-pro'),
        'middleware' => ['web', 'auth'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    'per_page' => env('AUDIT_PRO_PER_PAGE', 20),

    /*
    |--------------------------------------------------------------------------
    | Log Retention (days)
    |--------------------------------------------------------------------------
    | Logs older than this number of days will be deleted by the clean command.
    | Set to null to keep logs forever.
    */
    'retention_days' => env('AUDIT_PRO_RETENTION', null),

    /*
    |--------------------------------------------------------------------------
    | Request Tracking
    |--------------------------------------------------------------------------
    | Configure which request data to capture.
    */
    'request' => [
        'ip'         => true,
        'user_agent' => true,
        'device'     => true,  // Requires jenssegers/agent
        'browser'    => true,
        'platform'   => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel UI
    |--------------------------------------------------------------------------
    */
    'ui' => [
        'title'       => 'Activity & Audit Logs',
        'brand'       => 'AuditPro',
        'date_format' => 'd M Y, H:i',
        'per_page'    => 20,
    ],

    /*
    |--------------------------------------------------------------------------
    | Export Configuration
    |--------------------------------------------------------------------------
    */
    'export' => [
        'filename_prefix' => 'audit-log',
        'max_records'     => 50000, // safety limit for CSV export
    ],

    /*
    |--------------------------------------------------------------------------
    | Causer (User) Resolution
    |--------------------------------------------------------------------------
    | The guard to use for resolving the authenticated user.
    */
    'auth_guard' => null, // null = default guard

    /*
    |--------------------------------------------------------------------------
    | Disable Logging for Specific Routes
    |--------------------------------------------------------------------------
    | Route name patterns where logging will be suppressed.
    */
    'disable_for_routes' => [
        // 'telescope.*',
        // 'horizon.*',
    ],

];
