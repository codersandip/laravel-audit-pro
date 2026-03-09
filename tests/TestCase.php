<?php

namespace Codersandip\AuditPro\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use Codersandip\AuditPro\AuditProServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [AuditProServiceProvider::class];
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Create the table for the DummyModel test fixture
        \Illuminate\Support\Facades\Schema::create('dummy_models', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->timestamps();
        });
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
        ]);
        $app['config']->set('audit-pro.enabled', true);
        $app['config']->set('audit-pro.queue.enabled', false);
    }
}
