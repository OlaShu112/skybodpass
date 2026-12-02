<?php

namespace App\Modules\Compliance\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Authentication\Models\User;
use App\Modules\Compliance\Models\VerificationCase;
use App\Modules\Compliance\Services\VerificationService;
use App\Modules\Platform\Support\Paginated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VerificationQueueController extends Controller
{
    public function __construct(private VerificationService $service) {}

    public function index(Request $request): array
    {
        $q = VerificationCase::with(['applicant:id,name,type', 'document.type:id,name', 'organisation:id,name', 'territory:id,name', 'assignee:id,name']);

        // Default view = open cases; pass status=all for everything.
        $status = $request->input('status', 'open');
        if ($status === 'open') {
            $q->whereIn('status', VerificationCase::OPEN_STATUSES);
        } elseif ($status !== 'all') {
            $q->where('status', $status);
        }

        foreach (['priority', 'tenant_id', 'territory_id'] as $f) {
            if ($v = $request->input($f)) {
                $q->where($f, $v);
            }
        }
        if ($request->boolean('mine')) {
            $q->where('assigned_to', $request->user()->id);
        }
        if ($a = $request->input('assigned_to')) {
            $a === 'none' ? $q->whereNull('assigned_to') : $q->where('assigned_to', $a);
        }
        if ($t = $request->input('document_type_id')) {
            $q->whereHas('document', fn ($d) => $d->where('document_type_id', $t));
        }
        if ($from = $request->input('date_from')) {
            $q->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $q->whereDate('created_at', '<=', $to);
        }
        if ($s = $request->input('search')) {
            $q->where(fn ($w) => $w->where('reference', 'like', "%$s%")->orWhereHas('applicant', fn ($u) => $u->where('name', 'like', "%$s%")));
        }

        // urgent > high > normal, then oldest first
        $q->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 ELSE 2 END")->orderBy('created_at');

        return Paginated::from($q->paginate(Paginated::perPage($request)), fn ($c) => $this->present($c));
    }

    public function show(VerificationCase $case): JsonResponse
    {
        $case->load(['applicant:id,name,email,type,compliance_status', 'document.type', 'organisation:id,name', 'territory:id,name', 'assignee:id,name', 'decisions.actor:id,name', 'evidence']);

        return response()->json(['data' => $this->present($case) + [
            'applicant_email' => $case->applicant?->email,
            'applicant_compliance' => $case->applicant?->compliance_status,
            'document' => [
                'id' => $case->document->id,
                'type' => $case->document->type?->name,
                'original_name' => $case->document->original_name,
                'mime' => $case->document->mime,
                'has_file' => (bool) $case->document->file_path,
                'issued_at' => $case->document->issued_at?->toDateString(),
                'expires_at' => $case->document->expires_at?->toDateString(),
            ],
            'decision_reason' => $case->decision_reason,
            'history' => $case->decisions->map(fn ($d) => [
                'id' => $d->id, 'decision' => $d->decision, 'reason' => $d->reason, 'actor' => $d->actor?->name, 'meta' => $d->meta, 'when' => $d->created_at,
            ]),
            'evidence' => $case->evidence->map(fn ($e) => [
                'id' => $e->id, 'reference' => $e->reference, 'version' => $e->version, 'original_name' => $e->original_name, 'notes' => $e->notes,
            ]),
        ]]);
    }

    public function assign(Request $request, VerificationCase $case): JsonResponse
    {
        $data = $request->validate(['officer_id' => ['required', 'integer', 'exists:users,id']]);
        $this->assertOfficer((int) $data['officer_id']);

        return $this->respond($this->service->assign($case, $request->user(), $data['officer_id']));
    }

    public function bulkAssign(Request $request): JsonResponse
    {
        $data = $request->validate([
            'case_ids' => ['required', 'array', 'min:1', 'max:200'],
            'case_ids.*' => ['integer', 'exists:verification_cases,id'],
            'officer_id' => ['required', 'integer', 'exists:users,id'],
        ]);
        $this->assertOfficer((int) $data['officer_id']);

        $done = 0;
        foreach (VerificationCase::whereIn('id', $data['case_ids'])->get() as $case) {
            if ($case->isOpen()) {
                $this->service->assign($case, $request->user(), $data['officer_id']);
                $done++;
            }
        }

        return response()->json(['message' => "$done case(s) assigned.", 'assigned' => $done]);
    }

    public function priority(Request $request, VerificationCase $case): JsonResponse
    {
        $data = $request->validate(['priority' => ['required', Rule::in(['normal', 'high', 'urgent'])]]);

        return $this->respond($this->service->setPriority($case, $request->user(), $data['priority']));
    }

    public function approve(Request $request, VerificationCase $case): JsonResponse
    {
        $data = $request->validate(['notes' => ['nullable', 'string', 'max:2000']]);

        return $this->respond($this->service->approve($case, $request->user(), $data['notes'] ?? null));
    }

    public function reject(Request $request, VerificationCase $case): JsonResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:3', 'max:2000']]);

        return $this->respond($this->service->reject($case, $request->user(), $data['reason']));
    }

    public function requestCorrection(Request $request, VerificationCase $case): JsonResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:3', 'max:2000']]);

        return $this->respond($this->service->requestCorrection($case, $request->user(), $data['reason']));
    }

    public function escalate(Request $request, VerificationCase $case): JsonResponse
    {
        $data = $request->validate([
            'senior_id' => ['required', 'integer', 'exists:users,id'],
            'reason' => ['required', 'string', 'min:3', 'max:2000'],
        ]);
        $this->assertOfficer((int) $data['senior_id'], 'verification.escalate');

        return $this->respond($this->service->escalate($case, $request->user(), $data['senior_id'], $data['reason']));
    }

    /** Users who may review cases (for the assignment dropdown). */
    public function officers(): JsonResponse
    {
        $officers = User::where('status', 'active')->whereIn('type', ['administrator', 'staff'])->get()
            ->filter(fn (User $u) => $u->hasPermission('verification.review'))
            ->map(fn (User $u) => ['id' => $u->id, 'name' => $u->name, 'senior' => $u->hasPermission('verification.escalate')])->values();

        return response()->json(['data' => $officers]);
    }

    private function assertOfficer(int $userId, string $permission = 'verification.review'): void
    {
        $user = User::find($userId);
        abort_unless($user && $user->status === 'active' && $user->hasPermission($permission), 422, 'That user is not authorised to take this case.');
    }

    private function respond(VerificationCase $case): JsonResponse
    {
        return response()->json(['data' => $this->present($case->fresh(['applicant:id,name,type', 'document.type:id,name', 'organisation:id,name', 'territory:id,name', 'assignee:id,name']))]);
    }

    private function present(VerificationCase $c): array
    {
        return [
            'id' => $c->id,
            'reference' => $c->reference,
            'applicant' => $c->applicant ? ucfirst($c->applicant->type === 'provider' ? 'Provider' : 'Carer').' #'.$c->applicant->id : null,
            'applicant_id' => $c->user_id,
            'applicant_name' => $c->applicant?->name,
            'document_type' => $c->document?->type?->name,
            'priority' => $c->priority,
            'status' => $c->status,
            'organisation' => $c->organisation?->name,
            'territory' => $c->territory?->name,
            'assigned_to' => $c->assignee?->name,
            'assigned_to_id' => $c->assigned_to,
            'created_at' => $c->created_at,
        ];
    }
}
