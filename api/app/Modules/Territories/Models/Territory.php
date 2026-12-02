<?php

namespace App\Modules\Territories\Models;

use App\Modules\Tenancy\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Territory extends Model
{
    use BelongsToTenant;

    protected $fillable = ['tenant_id', 'name', 'postcodes', 'status'];

    protected function casts(): array
    {
        return ['postcodes' => 'array'];
    }
}
