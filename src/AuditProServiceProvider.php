<?php

namespace Codersandip\AuditPro;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Codersandip\AuditPro\Console\Commands\CleanLogsCommand;
use Codersandip\AuditPro\Console\Commands\ExportLogsCommand;

class AuditProServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Merge default config
        $this->mergeConfigFrom(
            __DIR__ . '/../config/audit-pro.php',
            'audit-pro'
        );

        // Bind the main AuditLogger to the container
        $this->app->singleton(AuditLogger::class, function ($app) {
            return new AuditLogger($app['config']['audit-pro']);
        });

        // Bind Facade accessor
        $this->app->alias(AuditLogger::class, 'audit-pro');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPublishing();
        $this->registerRoutes();
        $this->registerViews();
        $this->registerCommands();
        $this->registerObservers();
        $this->registerMiddleware();
    }

    /**
     * Register publishable resources.
     */
    protected function registerPublishing(): void
    {
        if ($this->app->runningInConsole()) {
            // Config
            $this->publishes([
                __DIR__ . '/../config/audit-pro.php' => config_path('audit-pro.php'),
            ], 'audit-pro-config');

            // Migrations
            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'audit-pro-migrations');

            // Views
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/audit-pro'),
            ], 'audit-pro-views');

            // Assets
            $this->publishes([
                __DIR__ . '/../resources/assets' => public_path('vendor/audit-pro'),
            ], 'audit-pro-assets');
        }

        // Load package migrations automatically
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    /**
     * Register package routes.
     */
    protected function registerRoutes(): void
    {
        if (config('audit-pro.routes.enabled', true)) {
            Route::group($this->routeConfig(), function () {
                $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
            });
        }
    }

    /**
     * Build route group configuration.
     */
    protected function routeConfig(): array
    {
        $config = [
            'prefix'     => config('audit-pro.routes.prefix', 'audit-pro'),
            'middleware' => config('audit-pro.routes.middleware', ['web', 'auth']),
            'as'         => 'audit-pro.',
        ];

        return $config;
    }

    /**
     * Register package views.
     */
    protected function registerViews(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'audit-pro');
    }

    /**
     * Register Artisan commands.
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                CleanLogsCommand::class,
                ExportLogsCommand::class,
            ]);
        }
    }

    /**
     * Boot model observers based on config.
     */
    protected function registerObservers(): void
    {
        $models = config('audit-pro.observe_models', []);

        foreach ($models as $model) {
            if (class_exists($model)) {
                $model::observe(\Codersandip\AuditPro\Observers\ActivityObserver::class);
            }
        }
    }

    /**
     * Register route middleware aliases.
     */
    protected function registerMiddleware(): void
    {
        $router = $this->app['router'];
        $router->aliasMiddleware('audit-pro.auth', \Codersandip\AuditPro\Http\Middleware\AuditProAuth::class);
        $router->aliasMiddleware('audit-pro.disable', \Codersandip\AuditPro\Http\Middleware\DisableLogging::class);
    }
}
