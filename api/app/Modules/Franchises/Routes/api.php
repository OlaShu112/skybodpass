<?php

use App\Modules\Franchises\Http\Controllers\FranchiseController as C;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/franchises')->middleware(['auth:sanctum', 'permission:admin.access'])->group(function () {
    Route::get('/', [C::class, 'index'])->middleware('permission:franchises.view');
    Route::get('/{id}', [C::class, 'show'])->middleware('permission:franchises.view');
    Route::post('/', [C::class, 'store'])->middleware('permission:franchises.create');
    Route::put('/{id}', [C::class, 'update'])->middleware('permission:franchises.update');
    Route::delete('/{id}', [C::class, 'destroy'])->middleware('permission:franchises.delete');
    Route::post('/{id}/status', [C::class, 'status'])->middleware('permission:franchises.status');
});
