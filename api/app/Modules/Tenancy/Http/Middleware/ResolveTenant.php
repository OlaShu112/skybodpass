<?php

namespace App\Modules\Tenancy\Http\Middleware;

use App\Modules\Tenancy\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the active workspace from the X-Tenant header (tenant slug) and
 * verifies the authenticated user actually belongs to it.
 */
class ResolveTenant
{
    public function __construct(private TenantContext $context) {}

    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->header('X-Tenant');

        abort_if(! $slug, 400, 'Missing X-Tenant header.');

        $tenant = $request->user()->tenants()->where('slug', $slug)->first();

        abort_if(! $tenant, 403, 'You do not have access to this workspace.');
        abort_if($tenant->status !== 'active', 403, 'This workspace is not active.');

        $this->context->set($tenant);
        $request->attributes->set('tenant_role', $tenant->pivot->role);

        return $next($request);
    }
}
