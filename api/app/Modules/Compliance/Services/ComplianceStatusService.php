<?php

namespace App\Modules\Compliance\Services;

use App\Modules\Authentication\Models\User;
use App\Modules\Compliance\Models\ComplianceDocument;
use App\Modules\Compliance\Models\ComplianceOverride;
use App\Modules\Compliance\Models\DocumentType;

/**
 * Traffic-light compliance:
 *  green - every mandatory requirement verified and in date
 *  amber - expiring soon, pending review, or missing non-critical requirements
 *  red   - expired/rejected mandatory documents, or missing critical requirements
 *  grey  - not assessed: nothing has been submitted yet
 */
class ComplianceStatusService
{
    public const ELIGIBILITY = [
        'green' => 'eligible',
        'amber' => 'requires_assessment',
        'red' => 'blocked',
        'grey' => 'not_cleared',
    ];

    public function evaluate(User $user): array
    {
        $appliesTo = $user->type === 'provider' ? 'provider' : 'worker';

        $types = DocumentType::where('is_active', true)->where('is_mandatory', true)->where('applies_to', $appliesTo)->orderBy('id')->get();

        $docs = ComplianceDocument::where('user_id', $user->id)->orderBy('id')->get()
            ->groupBy('document_type_id')->map(fn ($g) => $g->last()); // latest submission per type

        $overrides = ComplianceOverride::where('user_id', $user->id)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhereDate('expires_at', '>=', today()))
            ->pluck('id', 'document_type_id');

        $items = [];
        $satisfied = 0;
        $red = $amber = false;

        foreach ($types as $type) {
            $doc = $docs->get($type->id);
            $state = $this->state($type, $doc);
            $overridden = $overrides->has($type->id);

            if ($overridden) {
                $effective = 'verified';
            } else {
                $effective = $state;
            }

            if (in_array($effective, ['verified', 'expiring'], true)) {
                $satisfied++;
            }

            if (in_array($effective, ['expired', 'rejected'], true) || ($effective === 'missing' && $type->is_critical)) {
                $red = true;
            } elseif (in_array($effective, ['expiring', 'pending', 'missing'], true)) {
                $amber = true;
            }

            $items[] = [
                'document_type_id' => $type->id,
                'name' => $type->name,
                'critical' => $type->is_critical,
                'state' => $effective,
                'overridden' => $overridden,
                'expires_at' => $doc?->expires_at?->toDateString(),
            ];
        }

        $status = $docs->isEmpty() ? 'grey' : ($red ? 'red' : ($amber ? 'amber' : 'green'));
        $score = $types->count() ? (int) round(100 * $satisfied / $types->count()) : 0;

        return [
            'status' => $status,
            'score' => $score,
            'eligibility' => self::ELIGIBILITY[$status],
            'items' => $items,
        ];
    }

    /** verified | expiring | pending | expired | rejected | missing */
    private function state(DocumentType $type, ?ComplianceDocument $doc): string
    {
        if (! $doc) {
            return 'missing';
        }

        return match ($doc->status) {
            'verified' => $this->verifiedState($type, $doc),
            'expired' => 'expired',
            'rejected' => 'rejected',
            default => 'pending', // pending | in_review | correction_requested
        };
    }

    private function verifiedState(DocumentType $type, ComplianceDocument $doc): string
    {
        if (! $doc->expires_at) {
            return 'verified';
        }
        if ($doc->expires_at->isPast() && ! $doc->expires_at->isToday()) {
            return 'expired';
        }

        return $doc->expires_at->lte(today()->addDays($type->expiry_warning_days)) ? 'expiring' : 'verified';
    }

    /** Recompute and store the cached status on the user (used by dashboard + filters). */
    public function refresh(User $user): array
    {
        $result = $this->evaluate($user);
        $user->forceFill(['compliance_status' => $result['status'], 'compliance_score' => $result['score']])->saveQuietly();

        return $result;
    }
}
