<?php

namespace App\Modules\Tenancy\Models;

use App\Modules\Authentication\Models\User;
use App\Modules\Territories\Models\Territory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    public const TYPE_HEAD_OFFICE = 'head_office';
    public const TYPE_FRANCHISE = 'franchise';
    public const TYPE_BUSINESS = 'business';

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_SUSPENDED = 'suspended';

    protected $fillable = ['parent_id', 'type', 'name', 'slug', 'status', 'contact_email', 'contact_phone', 'address', 'branding', 'settings'];

    protected function casts(): array
    {
        return ['branding' => 'array', 'settings' => 'array'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function territories(): HasMany
    {
        return $this->hasMany(Territory::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }
}
