<?php

namespace App\Modules\Platform\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Authentication\Models\User;
use App\Modules\Compliance\Models\ComplianceDocument;
use App\Modules\Compliance\Models\VerificationCase;
use App\Modules\Compliance\Models\VerificationDecision;
use App\Modules\Tenancy\Models\Tenant;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $people = User::whereIn('type', ['worker', 'provider']);
        $carers = User::where('type', 'worker');

        $breakdown = (clone $carers)->selectRaw('compliance_status, count(*) c')->groupBy('compliance_status')->pluck('c', 'compliance_status');
        $totalCarers = (clone $carers)->count();
        $green = (int) ($breakdown['green'] ?? 0);

        $activity = collect(range(9, 0))->map(function ($daysAgo) {
            $day = today()->subDays($daysAgo);

            return [
                'date' => $day->toDateString(),
                'label' => $day->format('d M'),
                'count' => VerificationDecision::whereDate('created_at', $day)
                    ->whereIn('decision', ['approved', 'rejected', 'correction_requested'])->count(),
            ];
        })->values();

        $queue = VerificationCase::with(['applicant:id,type', 'document.type:id,name'])
            ->whereIn('status', VerificationCase::OPEN_STATUSES)
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 ELSE 2 END")->orderBy('created_at')->limit(5)->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'applicant' => ($c->applicant?->type === 'provider' ? 'Provider' : 'Carer').' #'.$c->user_id,
                'document' => $c->document?->type?->name,
                'priority' => $c->priority,
                'status' => $c->status,
            ]);

        return response()->json(['data' => [
            'stats' => [
                'registered_carers' => $totalCarers,
                'active_providers' => User::where('type', 'provider')->where('status', 'active')->count(),
                'pending_verification' => VerificationCase::whereIn('status', VerificationCase::OPEN_STATUSES)->count(),
                'active_franchises' => Tenant::where('type', 'franchise')->where('status', 'active')->count(),
                'registered_businesses' => Tenant::where('type', 'business')->count(),
                'expiring_documents' => ComplianceDocument::where('status', 'verified')->whereBetween('expires_at', [today(), today()->addDays(30)])->count(),
                'active_placements' => 0, // Placements module not built yet
                'compliance_rate' => $totalCarers ? (int) round(100 * $green / $totalCarers) : 0,
            ],
            'compliance_status' => [
                'compliant' => $green,
                'action_required' => (int) ($breakdown['amber'] ?? 0),
                'non_compliant' => (int) ($breakdown['red'] ?? 0),
                'not_assessed' => (int) ($breakdown['grey'] ?? 0),
                'total' => $totalCarers,
            ],
            'verification_activity' => $activity,
            'verification_queue' => $queue,
        ]]);
    }
}
