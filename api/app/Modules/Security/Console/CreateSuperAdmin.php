<?php

namespace App\Modules\Security\Console;

use App\Modules\Authentication\Models\User;
use App\Modules\Security\Models\Role;
use App\Modules\Security\Models\RoleAssignment;
use Illuminate\Console\Command;

class CreateSuperAdmin extends Command
{
    protected $signature = 'skybod:create-super-admin {email} {name} {--password= : Min 10 characters; prompted if omitted}';

    protected $description = 'Create (or promote) a Super Admin account. Use this in production instead of seeded demo accounts.';

    public function handle(): int
    {
        $role = Role::where('slug', 'super-admin')->first();
        if (! $role) {
            $this->error('Run `php artisan db:seed --class=RolesAndPermissionsSeeder` first.');

            return self::FAILURE;
        }

        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $password = $this->option('password') ?: $this->secret('Password (min 10 characters)');
            if (strlen((string) $password) < 10) {
                $this->error('Password must be at least 10 characters.');

                return self::FAILURE;
            }
            $user = User::create(['name' => $this->argument('name'), 'email' => $this->argument('email'), 'password' => $password, 'type' => 'administrator']);
        }

        RoleAssignment::firstOrCreate(['user_id' => $user->id, 'role_id' => $role->id, 'tenant_id' => null]);
        $this->info("{$user->email} is now a Super Admin.");

        return self::SUCCESS;
    }
}
