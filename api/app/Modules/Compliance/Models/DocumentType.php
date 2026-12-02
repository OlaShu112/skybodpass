<?php

namespace App\Modules\Compliance\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentType extends Model
{
    protected $fillable = ['name', 'category', 'applies_to', 'is_mandatory', 'is_critical', 'validity_months', 'expiry_warning_days', 'is_active'];

    protected function casts(): array
    {
        return ['is_mandatory' => 'boolean', 'is_critical' => 'boolean', 'is_active' => 'boolean'];
    }
}
