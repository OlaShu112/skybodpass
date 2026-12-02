<?php

use App\Modules\Security\Http\Controllers\RoleAssignmentController;
use App\Modules\Security\Http\Controllers\RoleController;
use App\Modules\Security\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['auth:sanctum', 'permission:admin.access'])->group(function () {
    Route::get('roles', [RoleController::class, 'index'])->middleware('permission:roles.view');
    Route::get('roles/permissions', [RoleController::class, 'permissions'])->middleware('permission:roles.view');
    Route::get('roles/{role}', [RoleController::class, 'show'])->middleware('permission:roles.view');
    Route::post('roles', [RoleController::class, 'store'])->middleware('permission:roles.create');
    Route::put('roles/{role}', [RoleController::class, 'update'])->middleware('permission:roles.update');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->middleware('permission:roles.delete');

    Route::get('role-assignments', [RoleAssignmentController::class, 'index'])->middleware('permission:roles.view');
    Route::post('role-assignments', [RoleAssignmentController::class, 'store'])->middleware('permission:roles.assign');
    Route::delete('role-assignments/{assignment}', [RoleAssignmentController::class, 'destroy'])->middleware('permission:roles.assign');

    Route::middleware('permission:security.view')->group(function () {
        Route::get('security/login-history', [SecurityController::class, 'loginHistory']);
        Route::get('security/events', [SecurityController::class, 'events']);
        Route::get('security/sessions', [SecurityController::class, 'sessions']);
    });
    Route::delete('security/sessions/{id}', [SecurityController::class, 'revokeSession'])->middleware('permission:security.manage');
});
