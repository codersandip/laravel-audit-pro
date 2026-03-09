<?php

namespace Codersandip\AuditPro\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Codersandip\AuditPro\Traits\HasActivityLog;

/**
 * Dummy model used in tests.
 */
class DummyModel extends Model
{
    use HasActivityLog;

    protected $table    = 'dummy_models';
    protected $fillable = ['name', 'email'];
}
