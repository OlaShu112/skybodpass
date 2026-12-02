<?php

namespace App\Modules\Compliance\Models;

use App\Modules\Authentication\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerificationDecision extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['verification_case_id', 'decision', 'reason', 'actor_id', 'meta'];

    protected function casts(): array
    {
        return ['meta' => 'array'];
    }

    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'actor_id'); }

    public function case(): BelongsTo { return $this->belongsTo(VerificationCase::class, 'verification_case_id'); }
}
