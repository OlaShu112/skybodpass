<?php

namespace App\Modules\Security\Models;

use App\Modules\Authentication\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'is_system', 'is_super_admin'];

    protected function casts(): array
    {
        return ['is_system' => 'boolean', 'is_super_admin' => 'boolean'];
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'permission_role');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'role_assignments')->withPivot('tenant_id')->withTimestamps();
    }
}
