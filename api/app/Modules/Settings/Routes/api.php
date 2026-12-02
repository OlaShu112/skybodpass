<?php

use App\Modules\Settings\Http\Controllers\AppSettingsController;
use Illuminate\Support\Facades\Route;

// Public (no auth): branding for the login page, public website and favicon.
Route::get('public/settings', [AppSettingsController::class, 'publicShow'])->middleware('throttle:60,1');

Route::prefix('admin/settings')->middleware(['auth:sanctum', 'permission:admin.access'])->group(function () {
    Route::get('app', [AppSettingsController::class, 'show'])->middleware('permission:settings.view');
    Route::post('app', [AppSettingsController::class, 'update'])->middleware('permission:settings.manage');
});
