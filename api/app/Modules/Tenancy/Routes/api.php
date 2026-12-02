<?php

use App\Modules\Tenancy\Http\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    // Workspace switching: every tenant the user belongs to.
    Route::get('/workspaces', [WorkspaceController::class, 'index']);

    // Scoped to the tenant named in the X-Tenant header.
    Route::middleware('tenant')->get('/workspace', [WorkspaceController::class, 'show']);
});
