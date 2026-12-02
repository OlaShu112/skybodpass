<?php

namespace App\Modules\Compliance\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Authentication\Models\User;
use App\Modules\Compliance\Models\ComplianceDocument;
use App\Modules\Compliance\Models\ComplianceOverride;
use App\Modules\Compliance\Models\DocumentType;
use App\Modules\Compliance\Models\VerificationDecision;
use App\Modules\Compliance\Services\ComplianceStatusService;
use App\Modules\Platform\Support\Paginated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ComplianceController extends Controller
{
    public function __construct(private ComplianceStatusService $status) {}

    public function overview(): JsonResponse
    {
        $counts = User::whereIn('type', ['worker', 'provider'])->selectRaw('compliance_status, count(*) c')->groupBy('compliance_status')->pluck('c', 'compliance_status');

        return response()->json(['data' => [
            'green' => (int) ($counts['green'] ?? 0),
            'amber' => (int) ($counts['amber'] ?? 0),
            'red' => (int) ($counts['red'] ?? 0),
            'grey' => (int) ($counts['grey'] ?? 0),
            'expiring_30_days' => ComplianceDocument::where('status', 'verified')->whereBetween('expires_at', [today(), today()->addDays(30)])->count(),
        ]]);
    }

    /** Compliance passports: one row per carer/provider with the traffic light. */
    public function passports(Request $request): array
    {
        $q = User::whereIn('type', $request->input('type') ? [$request->input('type')] : ['worker', 'provider']);

        if ($s = $request->input('compliance_status')) {
            $q->where('compliance_status', $s);
        }
        if ($search = $request->input('search')) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%"));
        }
        [$col, $dir] = Paginated::sort($request, ['name', 'compliance_status', 'compliance_score'], 'compliance_score', 'asc');

        return Paginated::from($q->orderBy($col, $dir)->paginate(Paginated::perPage($request)), fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'ref' => ($u->type === 'provider' ? 'Provider' : 'Carer').' #'.$u->id,
            'type' => $u->type,
            'compliance_status' => $u->compliance_status,
            'compliance_score' => $u->compliance_score,
            'eligibility' => ComplianceStatusService::ELIGIBILITY[$u->compliance_status] ?? 'not_cleared',
        ]);
    }

    public function passport(User $user): JsonResponse
    {
        abort_unless(in_array($user->type, ['worker', 'provider'], true), 404);

        return response()->json(['data' => [
            'id' => $user->id,
            'name' => $user->name,
            'ref' => ($user->type === 'provider' ? 'Provider' : 'Carer').' #'.$user->id,
        ] + $this->status->evaluate($user)]);
    }

    public function expiring(Request $request): array
    {
        $days = min((int) $request->input('days', 60), 365);

        $q = ComplianceDocument::with(['user:id,name,type', 'type:id,name'])->where('status', 'verified')
            ->whereNotNull('expires_at')->whereDate('expires_at', '<=', today()->addDays($days))->orderBy('expires_at');

        return Paginated::from($q->paginate(Paginated::perPage($request)), fn ($d) => [
            'id' => $d->id,
            'person' => ($d->user?->type === 'provider' ? 'Provider' : 'Carer').' #'.$d->user_id.' · '.$d->user?->name,
            'document' => $d->type?->name,
            'expires_at' => $d->expires_at->toDateString(),
            'days_left' => today()->diffInDays($d->expires_at, false),
            'state' => $d->expires_at->isPast() ? 'expired' : 'expiring',
        ]);
    }

    public function history(Request $request): array
    {
        $q = VerificationDecision::with(['actor:id,name', 'case:id,reference,user_id']);
        if ($d = $request->input('decision')) {
            $q->where('decision', $d);
        }
        if ($s = $request->input('search')) {
            $q->whereHas('case', fn ($c) => $c->where('reference', 'like', "%$s%"));
        }

        return Paginated::from($q->latest('id')->paginate(Paginated::perPage($request)), fn ($d) => [
            'id' => $d->id,
            'when' => $d->created_at,
            'case' => $d->case?->reference,
            'decision' => $d->decision,
            'reason' => $d->reason,
            'officer' => $d->actor?->name,
        ]);
    }

    /** Authenticated preview of a submitted document (private disk, never a public URL). */
    public function preview(ComplianceDocument $document)
    {
        abort_unless($document->file_path && Storage::disk('local')->exists($document->file_path), 404, 'No file is stored for this document.');
        AuditLogger::log('document.previewed', $document);

        return Storage::disk('local')->response($document->file_path, $document->original_name, ['Content-Disposition' => 'inline; filename="'.addslashes($document->original_name ?? 'document').'"']);
    }

    // ---- Compliance requirements (document types) CRUD ----
    public function requirements(Request $request): array
    {
        $q = DocumentType::query();
        if ($s = $request->input('search')) {
            $q->where('name', 'like', "%$s%");
        }
        [$col, $dir] = Paginated::sort($request, ['name', 'category', 'applies_to', 'created_at'], 'id', 'asc');

        return Paginated::from($q->orderBy($col, $dir)->paginate(Paginated::perPage($request)));
    }

    public function storeRequirement(Request $request): JsonResponse
    {
        $type = DocumentType::create($this->requirementData($request));
        AuditLogger::log('requirement.created', $type);

        return response()->json(['data' => $type], 201);
    }

    public function updateRequirement(Request $request, DocumentType $type): JsonResponse
    {
        $type->update($this->requirementData($request));
        AuditLogger::log('requirement.updated', $type);

        return response()->json(['data' => $type]);
    }

    public function destroyRequirement(DocumentType $type): JsonResponse
    {
        abort_if(ComplianceDocument::where('document_type_id', $type->id)->exists(), 422, 'Documents exist for this requirement. Deactivate it instead of deleting.');
        AuditLogger::log('requirement.deleted', $type, ['name' => $type->name]);
        $type->delete();

        return response()->json(['message' => 'Requirement deleted.']);
    }

    // ---- Overrides ----
    public function overrides(Request $request): array
    {
        $q = ComplianceOverride::with(['user:id,name', 'type:id,name', 'approver:id,name'])->latest('id');

        return Paginated::from($q->paginate(Paginated::perPage($request)), fn ($o) => [
            'id' => $o->id, 'person' => $o->user?->name, 'requirement' => $o->type?->name, 'reason' => $o->reason,
            'approved_by' => $o->approver?->name, 'expires_at' => $o->expires_at?->toDateString(), 'created_at' => $o->created_at,
        ]);
    }

    public function storeOverride(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'document_type_id' => ['required', 'integer', 'exists:document_types,id'],
            'reason' => ['required', 'string', 'min:10', 'max:2000'],
            'expires_at' => ['required', 'date', 'after:today'], // overrides must always lapse
        ]);

        $override = ComplianceOverride::create($data + ['approved_by' => $request->user()->id]);
        AuditLogger::log('compliance.override_created', $override, ['user_id' => $data['user_id']]);
        $this->status->refresh(User::findOrFail($data['user_id']));

        return response()->json(['data' => $override], 201);
    }

    public function destroyOverride(ComplianceOverride $override): JsonResponse
    {
        $user = $override->user;
        AuditLogger::log('compliance.override_removed', $override);
        $override->delete();
        $this->status->refresh($user);

        return response()->json(['message' => 'Override removed.']);
    }

    private function requirementData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(['identity', 'right_to_work', 'dbs', 'qualification', 'training', 'reference', 'other'])],
            'applies_to' => ['required', Rule::in(['worker', 'provider'])],
            'is_mandatory' => ['boolean'],
            'is_critical' => ['boolean'],
            'validity_months' => ['nullable', 'integer', 'min:1', 'max:240'],
            'expiry_warning_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'is_active' => ['boolean'],
        ]);
    }
}
