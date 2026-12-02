<?php

use App\Modules\Authentication\Http\Controllers\AuthController;
use App\Modules\Authentication\Http\Controllers\ProfileController;
use App\Modules\Authentication\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});

Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');

// Own account (any signed-in user)
Route::prefix('profile')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [ProfileController::class, 'show']);
    Route::post('/', [ProfileController::class, 'update'])->middleware('throttle:20,1');
    Route::put('/password', [ProfileController::class, 'password'])->middleware('throttle:6,1');
});

// Super admin user management (CRUD + suspend / reactivate)
Route::prefix('admin/users')->middleware(['auth:sanctum', 'permission:admin.access'])->group(function () {
    Route::get('/', [UserController::class, 'index'])->middleware('permission:users.view');
    Route::get('/{user}', [UserController::class, 'show'])->middleware('permission:users.view');
    Route::post('/', [UserController::class, 'store'])->middleware('permission:users.create');
    Route::put('/{user}', [UserController::class, 'update'])->middleware('permission:users.update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete');
    Route::post('/{user}/suspend', [UserController::class, 'suspend'])->middleware('permission:users.suspend');
    Route::post('/{user}/reactivate', [UserController::class, 'reactivate'])->middleware('permission:users.suspend');
});
