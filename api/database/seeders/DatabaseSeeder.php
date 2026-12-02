<?php

namespace Database\Seeders;

use App\Modules\Authentication\Models\User;
use App\Modules\Security\Models\Role;
use App\Modules\Security\Models\RoleAssignment;
use App\Modules\Tenancy\Models\Tenant;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $head = Tenant::firstOrCreate(['slug' => 'head-office'], [
            'type' => Tenant::TYPE_HEAD_OFFICE, 'name' => 'Skybod Head Office', 'status' => Tenant::STATUS_ACTIVE,
        ]);

        if (app()->environment('local', 'testing')) {
            $this->seedLocalDemo($head);
        } else {
            $this->command?->warn('Non-local environment: create the first Super Admin with `php artisan skybod:create-super-admin`.');
        }
    }

    private function seedLocalDemo(Tenant $head): void
    {
        $franchises = [];
        foreach ([['Skybod Birmingham', 'birmingham'], ['Skybod Manchester', 'manchester']] as [$name, $slug]) {
            $franchises[] = Tenant::firstOrCreate(['slug' => $slug], [
                'parent_id' => $head->id, 'type' => Tenant::TYPE_FRANCHISE, 'name' => $name, 'status' => Tenant::STATUS_ACTIVE,
            ]);
        }

        // DEVELOPMENT ONLY accounts and password.
        $super = User::firstOrCreate(['email' => 'admin@skybodpass.test'], ['name' => 'Super Admin', 'password' => 'password', 'type' => 'administrator']);
        $super->tenants()->syncWithoutDetaching([$head->id => ['role' => 'owner']]);
        $this->assign($super, 'super-admin');

        $officer = User::firstOrCreate(['email' => 'officer@skybodpass.test'], ['name' => 'Compliance Officer', 'password' => 'password', 'type' => 'staff']);
        $this->assign($officer, 'compliance-officer');

        $senior = User::firstOrCreate(['email' => 'senior@skybodpass.test'], ['name' => 'Senior Compliance Officer', 'password' => 'password', 'type' => 'staff']);
        $this->assign($senior, 'senior-compliance-officer');

        foreach ([['birmingham@skybodpass.test', 'Birmingham Owner', 0], ['manchester@skybodpass.test', 'Manchester Owner', 1]] as [$email, $name, $i]) {
            $u = User::firstOrCreate(['email' => $email], ['name' => $name, 'password' => 'password', 'type' => 'staff']);
            $u->tenants()->syncWithoutDetaching([$franchises[$i]->id => ['role' => 'owner']]);
        }

        $this->call(DemoDataSeeder::class);
    }

    private function assign(User $user, string $slug): void
    {
        $role = Role::where('slug', $slug)->firstOrFail();
        RoleAssignment::firstOrCreate(['user_id' => $user->id, 'role_id' => $role->id, 'tenant_id' => null]);
    }
}
