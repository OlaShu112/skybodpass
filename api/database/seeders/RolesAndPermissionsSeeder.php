<?php

namespace Database\Seeders;

use App\Modules\Security\Models\Permission;
use App\Modules\Security\Models\Role;
use App\Modules\Security\Support\PermissionRegistry;
use Illuminate\Database\Seeder;

/** Safe to run repeatedly (and in production): syncs permissions and the built-in roles. */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PermissionRegistry::groups() as $group => $keys) {
            foreach ($keys as $key) {
                Permission::updateOrCreate(['key' => $key], ['group' => $group, 'description' => PermissionRegistry::describe($key)]);
            }
        }
        Permission::whereNotIn('key', PermissionRegistry::all())->delete();

        // Super Admin: every permission, implicitly (is_super_admin).
        Role::updateOrCreate(['slug' => 'super-admin'], [
            'name' => 'Super Admin', 'description' => 'Complete control of the platform.', 'is_system' => true, 'is_super_admin' => true,
        ]);

        $this->role('compliance-officer', 'Compliance Officer', 'Reviews and verifies compliance documents.', [
            'admin.access', 'dashboard.view', 'verification.view', 'verification.review',
            'evidence.view', 'evidence.upload', 'evidence.download', 'compliance.view',
        ]);

        $this->role('senior-compliance-officer', 'Senior Compliance Officer', 'Handles escalations, overrides and evidence retention.', [
            'admin.access', 'dashboard.view', 'verification.view', 'verification.assign', 'verification.review', 'verification.escalate',
            'evidence.view', 'evidence.upload', 'evidence.download', 'evidence.delete',
            'compliance.view', 'compliance.manage', 'compliance.override',
        ]);

        $this->role('head-office-staff', 'Head Office Staff', 'Day-to-day head office administration (no role or security management).', [
            'admin.access', 'dashboard.view', 'users.view', 'users.create', 'users.update',
            'franchises.view', 'territories.view', 'businesses.view', 'compliance.view', 'verification.view',
        ]);
    }

    private function role(string $slug, string $name, string $description, array $keys): void
    {
        $role = Role::updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $description, 'is_system' => true]);
        $role->permissions()->sync(Permission::whereIn('key', $keys)->pluck('id'));
    }
}
