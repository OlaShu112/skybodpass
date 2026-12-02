<?php

namespace App\Modules\Compliance\Models;

use App\Modules\Authentication\Models\User;
use App\Modules\Tenancy\Models\Tenant;
use App\Modules\Territories\Models\Territory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VerificationCase extends Model
{
    public const OPEN_STATUSES = ['pending', 'in_review', 'escalated'];

    protected $fillable = [
        'reference', 'compliance_document_id', 'user_id', 'tenant_id', 'territory_id', 'priority', 'status',
        'assigned_to', 'escalated_to', 'decision_reason', 'decided_by', 'decided_at',
    ];

    protected function casts(): array
    {
        return ['decided_at' => 'datetime'];
    }

    public function document(): BelongsTo { return $this->belongsTo(ComplianceDocument::class, 'compliance_document_id'); }

    public function applicant(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }

    public function organisation(): BelongsTo { return $this->belongsTo(Tenant::class, 'tenant_id'); }

    public function territory(): BelongsTo { return $this->belongsTo(Territory::class); }

    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }

    public function decisions(): HasMany { return $this->hasMany(VerificationDecision::class)->latest('id'); }

    public function evidence(): HasMany { return $this->hasMany(Evidence::class)->where('is_current', true); }

    public function isOpen(): bool { return in_array($this->status, self::OPEN_STATUSES, true); }
}
