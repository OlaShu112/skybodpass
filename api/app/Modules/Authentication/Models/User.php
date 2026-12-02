<?php

namespace App\Modules\Authentication\Models;

use App\Modules\Tenancy\Models\Tenant;

use App\Modules\Security\Models\Permission;
use App\Modules\Security\Models\Role;
use App\Modules\Security\Models\RoleAssignment;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * A single account across the platform (workers, staff, providers).
 * Membership of tenants and the role held in each is on the tenant_user pivot.
 */
class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'status', 'type', 'phone', 'last_login_at', 'compliance_status', 'compliance_score', 'organisation_id', 'avatar_path'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public const TYPES = ['administrator', 'staff', 'worker', 'provider', 'referral_partner'];

    private ?array $permissionCache = null;

    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? '/storage/'.$this->avatar_path : null;
    }

    public function roleAssignments(): HasMany
    {
        return $this->hasMany(RoleAssignment::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_assignments')->withPivot('tenant_id')->withTimestamps();
    }

    public function isSuperAdmin(): bool
    {
        return $this->roles()->where('is_super_admin', true)->exists();
    }

    /** @return string[] */
    public function permissionKeys(): array
    {
        if ($this->permissionCache !== null) {
            return $this->permissionCache;
        }

        if ($this->isSuperAdmin()) {
            return $this->permissionCache = Permission::pluck('key')->all();
        }

        return $this->permissionCache = Permission::whereIn('id', function ($q) {
            $q->select('permission_id')->from('permission_role')
                ->whereIn('role_id', $this->roleAssignments()->select('role_id'));
        })->pluck('key')->all();
    }

    public function hasPermission(string $key): bool
    {
        return in_array($key, $this->permissionKeys(), true);
    }

    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class)->withPivot('role')->withTimestamps();
    }
}
