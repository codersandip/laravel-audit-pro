<?php

use Illuminate\Support\Facades\Route;
use Codersandip\AuditPro\Http\Controllers\ActivityLogController;

/*
|--------------------------------------------------------------------------
| Audit Pro Web Routes
|--------------------------------------------------------------------------
| All routes are grouped under the prefix defined in config/audit-pro.php
| (default: /audit-pro) and wrapped with the configured middleware.
*/

Route::get('/', [ActivityLogController::class, 'index'])->name('index');
Route::get('/show/{activityLog}', [ActivityLogController::class, 'show'])->name('show');
Route::get('/export', [ActivityLogController::class, 'export'])->name('export');
