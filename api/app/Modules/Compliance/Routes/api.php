<?php

use App\Modules\Compliance\Http\Controllers\ComplianceController as Comp;
use App\Modules\Compliance\Http\Controllers\EvidenceController as Ev;
use App\Modules\Compliance\Http\Controllers\VerificationQueueController as Q;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/compliance')->middleware(['auth:sanctum', 'permission:admin.access'])->group(function () {
    // Verification queue
    Route::middleware('permission:verification.view')->group(function () {
        Route::get('queue', [Q::class, 'index']);
        Route::get('queue/officers', [Q::class, 'officers']);
        Route::get('queue/{case}', [Q::class, 'show']);
    });
    Route::post('queue/bulk-assign', [Q::class, 'bulkAssign'])->middleware('permission:verification.assign');
    Route::post('queue/{case}/assign', [Q::class, 'assign'])->middleware('permission:verification.assign');
    Route::post('queue/{case}/priority', [Q::class, 'priority'])->middleware('permission:verification.assign');
    Route::post('queue/{case}/approve', [Q::class, 'approve'])->middleware('permission:verification.review');
    Route::post('queue/{case}/reject', [Q::class, 'reject'])->middleware('permission:verification.review');
    Route::post('queue/{case}/request-correction', [Q::class, 'requestCorrection'])->middleware('permission:verification.review');
    Route::post('queue/{case}/escalate', [Q::class, 'escalate'])->middleware('permission:verification.escalate,verification.review');

    // Document preview
    Route::get('documents/{document}/preview', [Comp::class, 'preview'])->middleware('permission:verification.view');

    // Evidence (append-only, versioned)
    Route::get('evidence', [Ev::class, 'index'])->middleware('permission:evidence.view');
    Route::get('evidence/{evidence}', [Ev::class, 'show'])->middleware('permission:evidence.view');
    Route::post('evidence', [Ev::class, 'store'])->middleware('permission:evidence.upload');
    Route::post('evidence/{evidence}/versions', [Ev::class, 'newVersion'])->middleware('permission:evidence.upload');
    Route::get('evidence/{evidence}/download', [Ev::class, 'download'])->middleware('permission:evidence.download');
    Route::delete('evidence/{evidence}', [Ev::class, 'destroy'])->middleware('permission:evidence.delete');

    // Passports, traffic lights, expiry, history
    Route::middleware('permission:compliance.view')->group(function () {
        Route::get('overview', [Comp::class, 'overview']);
        Route::get('passports', [Comp::class, 'passports']);
        Route::get('passports/{user}', [Comp::class, 'passport']);
        Route::get('expiring', [Comp::class, 'expiring']);
        Route::get('history', [Comp::class, 'history']);
    });

    // Requirements (document types) CRUD
    Route::get('requirements', [Comp::class, 'requirements'])->middleware('permission:compliance.view');
    Route::post('requirements', [Comp::class, 'storeRequirement'])->middleware('permission:compliance.manage');
    Route::put('requirements/{type}', [Comp::class, 'updateRequirement'])->middleware('permission:compliance.manage');
    Route::delete('requirements/{type}', [Comp::class, 'destroyRequirement'])->middleware('permission:compliance.manage');

    // Overrides
    Route::get('overrides', [Comp::class, 'overrides'])->middleware('permission:compliance.view');
    Route::post('overrides', [Comp::class, 'storeOverride'])->middleware('permission:compliance.override');
    Route::delete('overrides/{override}', [Comp::class, 'destroyOverride'])->middleware('permission:compliance.override');
});
