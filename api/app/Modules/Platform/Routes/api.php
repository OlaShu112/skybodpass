<?php

use App\Modules\Platform\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => ['status' => 'ok', 'app' => 'skybodpass']);

Route::get('admin/dashboard', DashboardController::class)->middleware(['auth:sanctum', 'permission:dashboard.view']);
