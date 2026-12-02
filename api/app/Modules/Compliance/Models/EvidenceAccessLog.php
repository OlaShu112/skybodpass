<?php

namespace App\Modules\Compliance\Models;

use App\Modules\Authentication\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvidenceAccessLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['evidence_id', 'user_id', 'action', 'ip_address'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
