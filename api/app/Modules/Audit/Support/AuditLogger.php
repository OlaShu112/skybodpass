<?php

namespace App\Modules\Audit\Support;

use App\Modules\Audit\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

/** Append-only audit trail. Call from services/controllers on every sensitive action. */
class AuditLogger
{
    public static function log(string $action, ?Model $subject = null, array $meta = []): void
    {
        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'meta' => $meta ?: null,
            'ip_address' => request()->ip(),
        ]);
    }
}
