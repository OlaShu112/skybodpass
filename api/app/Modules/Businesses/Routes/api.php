<?php

use App\Modules\Businesses\Http\Controllers\BusinessController as C;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/businesses')->middleware(['auth:sanctum', 'permission:admin.access'])->group(function () {
    Route::get('/', [C::class, 'index'])->middleware('permission:businesses.view');
    Route::get('/{id}', [C::class, 'show'])->middleware('permission:businesses.view');
    Route::post('/', [C::class, 'store'])->middleware('permission:businesses.create');
    Route::put('/{id}', [C::class, 'update'])->middleware('permission:businesses.update');
    Route::delete('/{id}', [C::class, 'destroy'])->middleware('permission:businesses.delete');
    Route::post('/{id}/status', [C::class, 'status'])->middleware('permission:businesses.status');
});
