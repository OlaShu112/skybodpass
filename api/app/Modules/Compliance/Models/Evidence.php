<?php

namespace App\Modules\Compliance\Models;

use App\Modules\Authentication\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evidence extends Model
{
    use SoftDeletes;

    protected $table = 'evidence';

    protected $fillable = [
        'reference', 'version', 'is_current', 'verification_case_id', 'compliance_document_id', 'user_id', 'source', 'notes',
        'disk_path', 'original_name', 'mime', 'size', 'checksum', 'uploaded_by', 'reviewed_by', 'retention_until',
    ];

    protected $hidden = ['disk_path'];

    protected function casts(): array
    {
        return ['is_current' => 'boolean', 'retention_until' => 'date'];
    }

    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }

    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }

    public function subject(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }

    public function verificationCase(): BelongsTo { return $this->belongsTo(VerificationCase::class); }

    public function accessLogs(): HasMany { return $this->hasMany(EvidenceAccessLog::class)->latest('id'); }
}
