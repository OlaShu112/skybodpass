<?php

use App\Modules\Audit\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Route;

Route::get('admin/audit-logs', [AuditLogController::class, 'index'])->middleware(['auth:sanctum', 'permission:audit.view']);
