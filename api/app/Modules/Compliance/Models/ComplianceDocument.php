<?php

namespace App\Modules\Compliance\Models;

use App\Modules\Authentication\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplianceDocument extends Model
{
    protected $fillable = ['user_id', 'document_type_id', 'status', 'file_path', 'original_name', 'mime', 'issued_at', 'expires_at', 'submitted_at'];

    protected function casts(): array
    {
        return ['issued_at' => 'date', 'expires_at' => 'date', 'submitted_at' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function type(): BelongsTo { return $this->belongsTo(DocumentType::class, 'document_type_id'); }
}
