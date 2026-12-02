<?php

namespace App\Modules\Security\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Platform\Support\Paginated;
use App\Modules\Security\Models\LoginEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecurityController extends Controller
{
    public function loginHistory(Request $request): array
    {
        $q = LoginEvent::query();
        if ($e = $request->input('event')) {
            $q->where('event', $e);
        }
        if ($s = $request->input('search')) {
            $q->where('email', 'like', "%$s%");
        }

        return Paginated::from($q->latest('id')->paginate(Paginated::perPage($request)));
    }

    /** Failed and blocked sign-in attempts. */
    public function events(Request $request): array
    {
        $q = LoginEvent::whereIn('event', ['failed', 'suspended_attempt']);
        if ($s = $request->input('search')) {
            $q->where('email', 'like', "%$s%");
        }

        return Paginated::from($q->latest('id')->paginate(Paginated::perPage($request)));
    }

    public function sessions(Request $request): array
    {
        $rows = DB::table('sessions')->leftJoin('users', 'users.id', '=', 'sessions.user_id')
            ->whereNotNull('sessions.user_id')
            ->orderByDesc('sessions.last_activity')
            ->select('sessions.id', 'users.name', 'users.email', 'sessions.ip_address', 'sessions.user_agent', 'sessions.last_activity')
            ->paginate(Paginated::perPage($request));

        return Paginated::from($rows, fn ($r) => [
            'id' => $r->id,
            'name' => $r->name,
            'email' => $r->email,
            'ip_address' => $r->ip_address,
            'user_agent' => $r->user_agent,
            'current' => $r->id === $request->session()->getId(),
            'last_active' => date('c', $r->last_activity),
        ]);
    }

    public function revokeSession(Request $request, string $id): JsonResponse
    {
        abort_if($id === $request->session()->getId(), 422, 'Use Sign out to end your own session.');

        DB::table('sessions')->where('id', $id)->delete();
        AuditLogger::log('session.revoked', null, ['session' => substr($id, 0, 8)]);

        return response()->json(['message' => 'Session revoked.']);
    }
}
