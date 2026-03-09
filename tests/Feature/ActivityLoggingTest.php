<?php

namespace Codersandip\AuditPro\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Codersandip\AuditPro\Models\ActivityLog;
use Codersandip\AuditPro\Tests\TestCase;
use Codersandip\AuditPro\Tests\Fixtures\DummyModel;

class ActivityLoggingTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_logs_model_creation(): void
    {
        $model = DummyModel::create(['name' => 'Alice', 'email' => 'alice@example.com']);

        $this->assertDatabaseHas('activity_logs', [
            'event'        => 'created',
            'subject_type' => DummyModel::class,
            'subject_id'   => $model->id,
        ]);
    }

    /** @test */
    public function it_logs_model_update_with_diff(): void
    {
        $model = DummyModel::create(['name' => 'Alice', 'email' => 'alice@example.com']);
        $model->update(['name' => 'Bob']);

        $log = ActivityLog::where('event', 'updated')
                          ->where('subject_type', DummyModel::class)
                          ->latest()
                          ->first();

        $this->assertNotNull($log);
        $this->assertArrayHasKey('name', $log->new_values);
        $this->assertEquals('Bob', $log->new_values['name']);
        $this->assertEquals('Alice', $log->old_values['name']);
    }

    /** @test */
    public function it_logs_model_deletion(): void
    {
        $model = DummyModel::create(['name' => 'Alice', 'email' => 'alice@example.com']);
        $model->delete();

        $this->assertDatabaseHas('activity_logs', [
            'event'        => 'deleted',
            'subject_type' => DummyModel::class,
            'subject_id'   => $model->id,
        ]);
    }

    /** @test */
    public function it_respects_withoutAuditing(): void
    {
        $initialCount = ActivityLog::count();

        DummyModel::withoutAuditing(function () {
            DummyModel::create(['name' => 'Silent', 'email' => 'silent@example.com']);
        });

        $this->assertEquals($initialCount, ActivityLog::count());
    }

    /** @test */
    public function it_can_disable_logging_globally(): void
    {
        config(['audit-pro.enabled' => false]);

        DummyModel::create(['name' => 'Ghost', 'email' => 'ghost@example.com']);

        $this->assertEquals(0, ActivityLog::count());

        config(['audit-pro.enabled' => true]);
    }
}
