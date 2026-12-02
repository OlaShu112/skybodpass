<?php

namespace App\Modules\Compliance\Models;

use App\Modules\Authentication\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplianceOverride extends Model
{
    protected $fillable = ['user_id', 'document_type_id', 'reason', 'approved_by', 'expires_at'];

    protected function casts(): array
    {
        return ['expires_at' => 'date'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function type(): BelongsTo { return $this->belongsTo(DocumentType::class, 'document_type_id'); }

    public function approver(): BelongsTo { return $this->belongsTo(User::class, 'approved_by'); }
}
