<?php

namespace App\Modules\Security\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    public $timestamps = false;

    protected $fillable = ['key', 'group', 'description'];
}
