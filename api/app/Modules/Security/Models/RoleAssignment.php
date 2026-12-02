<?php

namespace App\Modules\Security\Models;

use App\Modules\Authentication\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoleAssignment extends Model
{
    protected $fillable = ['user_id', 'role_id', 'tenant_id', 'assigned_by'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function role(): BelongsTo { return $this->belongsTo(Role::class); }
}
