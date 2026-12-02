<?php

namespace App\Modules\Compliance\Services;

use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Authentication\Models\User;
use App\Modules\Compliance\Models\VerificationCase;
use App\Modules\Compliance\Models\VerificationDecision;
use Illuminate\Support\Facades\DB;

class VerificationService
{
    public function __construct(private ComplianceStatusService $status) {}

    public function assign(VerificationCase $case, User $actor, int $officerId): VerificationCase
    {
        $this->ensureOpen($case);

        $case->update(['assigned_to' => $officerId, 'status' => $case->status === 'pending' ? 'in_review' : $case->status]);
        $case->document->update(['status' => 'in_review']);
        $this->record($case, 'assigned', $actor, null, ['assigned_to' => $officerId]);

        return $case;
    }

    public function setPriority(VerificationCase $case, User $actor, string $priority): VerificationCase
    {
        $this->ensureOpen($case);

        $from = $case->priority;
        $case->update(['priority' => $priority]);
        $this->record($case, 'priority_changed', $actor, null, ['from' => $from, 'to' => $priority]);

        return $case;
    }

    public function approve(VerificationCase $case, User $actor, ?string $notes = null): VerificationCase
    {
        return $this->decide($case, $actor, 'approved', 'verified', $notes);
    }

    /** A reason is mandatory. */
    public function reject(VerificationCase $case, User $actor, string $reason): VerificationCase
    {
        return $this->decide($case, $actor, 'rejected', 'rejected', $reason);
    }

    public function requestCorrection(VerificationCase $case, User $actor, string $reason): VerificationCase
    {
        return $this->decide($case, $actor, 'correction_requested', 'correction_requested', $reason);
    }

    public function escalate(VerificationCase $case, User $actor, int $seniorId, string $reason): VerificationCase
    {
        $this->ensureOpen($case);

        $case->update(['status' => 'escalated', 'escalated_to' => $seniorId, 'assigned_to' => $seniorId]);
        $this->record($case, 'escalated', $actor, $reason, ['escalated_to' => $seniorId]);

        return $case;
    }

    private function decide(VerificationCase $case, User $actor, string $decision, string $documentStatus, ?string $reason): VerificationCase
    {
        $this->ensureOpen($case);

        DB::transaction(function () use ($case, $actor, $decision, $documentStatus, $reason) {
            $case->update([
                'status' => $decision,
                'decision_reason' => $reason,
                'decided_by' => $actor->id,
                'decided_at' => now(),
            ]);
            $case->document->update(['status' => $documentStatus]);
            $this->record($case, $decision, $actor, $reason);
        });

        $this->status->refresh($case->applicant);

        return $case;
    }

    private function ensureOpen(VerificationCase $case): void
    {
        abort_unless($case->isOpen(), 422, 'This case has already been decided.');
    }

    private function record(VerificationCase $case, string $decision, User $actor, ?string $reason, array $meta = []): void
    {
        VerificationDecision::create([
            'verification_case_id' => $case->id,
            'decision' => $decision,
            'reason' => $reason,
            'actor_id' => $actor->id,
            'meta' => $meta ?: null,
        ]);
        AuditLogger::log('verification.'.$decision, $case, $meta + ($reason ? ['reason' => $reason] : []));
    }
}
