<?php

namespace App\Modules\Security\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Usage: ->middleware('permission:users.view') or 'permission:a,b' (any of). */
class RequirePermission
{
    public function handle(Request $request, Closure $next, string ...$keys): Response
    {
        $user = $request->user();

        abort_unless($user && collect($keys)->contains(fn ($k) => $user->hasPermission($k)), 403, 'You do not have permission to do that.');

        return $next($request);
    }
}
