<?php

namespace App\Modules\Security\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Security\Models\Permission;
use App\Modules\Security\Models\Role;
use App\Modules\Security\Support\PermissionRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(): JsonResponse
    {
        $roles = Role::withCount(['permissions', 'users'])->orderBy('name')->get();

        return response()->json(['data' => $roles]);
    }

    public function show(Role $role): JsonResponse
    {
        return response()->json(['data' => $role->load('permissions:id,key')->loadCount('users')]);
    }

    public function permissions(): JsonResponse
    {
        $byKey = Permission::all()->keyBy('key');
        $groups = [];
        foreach (PermissionRegistry::groups() as $group => $keys) {
            $groups[] = [
                'group' => $group,
                'permissions' => collect($keys)->filter(fn ($k) => $byKey->has($k))
                    ->map(fn ($k) => ['id' => $byKey[$k]->id, 'key' => $k, 'description' => $byKey[$k]->description])->values(),
            ];
        }

        return response()->json(['data' => $groups]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'permission_ids' => ['array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = Role::create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
            'description' => $data['description'] ?? null,
        ]);
        $role->permissions()->sync($data['permission_ids'] ?? []);

        AuditLogger::log('role.created', $role, ['permissions' => count($data['permission_ids'] ?? [])]);

        return response()->json(['data' => $role->loadCount('permissions')], 201);
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        abort_if($role->is_super_admin, 422, 'The Super Admin role cannot be modified.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'permission_ids' => ['array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->update(['name' => $data['name'], 'description' => $data['description'] ?? null]);
        $role->permissions()->sync($data['permission_ids'] ?? []);

        AuditLogger::log('role.updated', $role, ['permissions' => count($data['permission_ids'] ?? [])]);

        return response()->json(['data' => $role->loadCount('permissions')]);
    }

    public function destroy(Role $role): JsonResponse
    {
        abort_if($role->is_system, 422, 'System roles cannot be deleted.');
        abort_if($role->users()->exists(), 422, 'Unassign this role from all users before deleting it.');

        AuditLogger::log('role.deleted', $role, ['name' => $role->name]);
        $role->delete();

        return response()->json(['message' => 'Role deleted.']);
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $base = $slug;
        for ($i = 2; Role::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
