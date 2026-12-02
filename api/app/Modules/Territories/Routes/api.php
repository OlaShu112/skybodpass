<?php

use App\Modules\Territories\Http\Controllers\TerritoryController as C;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/territories')->middleware(['auth:sanctum', 'permission:admin.access'])->group(function () {
    Route::get('/', [C::class, 'index'])->middleware('permission:territories.view');
    Route::post('/check-overlap', [C::class, 'checkOverlap'])->middleware('permission:territories.view');
    Route::get('/{id}', [C::class, 'show'])->middleware('permission:territories.view');
    Route::post('/', [C::class, 'store'])->middleware('permission:territories.create');
    Route::put('/{id}', [C::class, 'update'])->middleware('permission:territories.update');
    Route::delete('/{id}', [C::class, 'destroy'])->middleware('permission:territories.delete');
});
