<?php

namespace App\Modules\Security\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Platform\Support\Paginated;
use App\Modules\Security\Models\Role;
use App\Modules\Security\Models\RoleAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleAssignmentController extends Controller
{
    public function index(Request $request): array
    {
        $q = RoleAssignment::with(['user:id,name,email,type', 'role:id,name']);

        if ($roleId = $request->input('role_id')) {
            $q->where('role_id', $roleId);
        }
        if ($search = $request->input('search')) {
            $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%"));
        }

        return Paginated::from($q->latest('id')->paginate(Paginated::perPage($request)), fn ($a) => [
            'id' => $a->id,
            'user' => $a->user?->name,
            'email' => $a->user?->email,
            'user_type' => $a->user?->type,
            'role' => $a->role?->name,
            'assigned_at' => $a->created_at,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'tenant_id' => ['nullable', 'integer', 'exists:tenants,id'],
        ]);

        $role = Role::findOrFail($data['role_id']);
        // Only a Super Admin may hand out the Super Admin role.
        abort_if($role->is_super_admin && ! $request->user()->isSuperAdmin(), 403, 'Only a Super Admin can assign the Super Admin role.');

        $exists = RoleAssignment::where('user_id', $data['user_id'])->where('role_id', $data['role_id'])
            ->where('tenant_id', $data['tenant_id'] ?? null)->exists();
        abort_if($exists, 422, 'This user already has that role.');

        $assignment = RoleAssignment::create($data + ['assigned_by' => $request->user()->id]);
        AuditLogger::log('role.assigned', $assignment, ['user_id' => $data['user_id'], 'role' => $role->name]);

        return response()->json(['data' => $assignment], 201);
    }

    public function destroy(Request $request, RoleAssignment $assignment): JsonResponse
    {
        $role = $assignment->role;

        if ($role->is_super_admin) {
            abort_unless($request->user()->isSuperAdmin(), 403, 'Only a Super Admin can remove the Super Admin role.');
            $remaining = RoleAssignment::where('role_id', $role->id)->where('id', '!=', $assignment->id)->count();
            abort_if($remaining === 0, 422, 'There must always be at least one Super Admin.');
        }

        AuditLogger::log('role.unassigned', $assignment, ['user_id' => $assignment->user_id, 'role' => $role->name]);
        $assignment->delete();

        return response()->json(['message' => 'Role removed from user.']);
    }
}
