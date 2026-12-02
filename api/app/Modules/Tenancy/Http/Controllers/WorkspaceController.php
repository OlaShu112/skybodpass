<?php

namespace App\Modules\Tenancy\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tenancy\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $workspaces = $request->user()->tenants()
            ->where('status', 'active')
            ->get(['tenants.id', 'type', 'name', 'slug', 'branding'])
            ->map(fn ($t) => [
                'id' => $t->id,
                'type' => $t->type,
                'name' => $t->name,
                'slug' => $t->slug,
                'branding' => $t->branding,
                'role' => $t->pivot->role,
            ]);

        return response()->json(['data' => $workspaces]);
    }

    public function show(Request $request, TenantContext $context): JsonResponse
    {
        return response()->json([
            'data' => $context->get(),
            'role' => $request->attributes->get('tenant_role'),
        ]);
    }
}
