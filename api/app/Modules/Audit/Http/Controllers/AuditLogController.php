<?php

namespace App\Modules\Audit\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Models\AuditLog;
use App\Modules\Platform\Support\Paginated;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request): array
    {
        $q = AuditLog::with('actor:id,name');

        if ($a = $request->input('action')) {
            $q->where('action', 'like', "$a%");
        }
        if ($s = $request->input('search')) {
            $q->where(fn ($w) => $w->where('action', 'like', "%$s%")->orWhere('subject_type', 'like', "%$s%"));
        }
        if ($from = $request->input('date_from')) {
            $q->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $q->whereDate('created_at', '<=', $to);
        }

        return Paginated::from($q->latest('id')->paginate(Paginated::perPage($request)), fn ($l) => [
            'id' => $l->id,
            'when' => $l->created_at,
            'actor' => $l->actor?->name ?? 'System',
            'action' => $l->action,
            'subject' => $l->subject_type ? $l->subject_type.' #'.$l->subject_id : null,
            'ip_address' => $l->ip_address,
            'details' => $l->meta ? json_encode($l->meta) : null,
        ]);
    }
}
