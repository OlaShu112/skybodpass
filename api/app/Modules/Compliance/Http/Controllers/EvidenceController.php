<?php

namespace App\Modules\Compliance\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Compliance\Models\Evidence;
use App\Modules\Compliance\Services\EvidenceService;
use App\Modules\Platform\Support\Paginated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EvidenceController extends Controller
{
    private const FILE_RULES = ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'];

    public function __construct(private EvidenceService $service) {}

    public function index(Request $request): array
    {
        $q = Evidence::with(['uploader:id,name', 'subject:id,name,type']);

        // Current versions by default; ?all_versions=1 for full history.
        if (! $request->boolean('all_versions')) {
            $q->where('is_current', true);
        }
        if ($c = $request->input('verification_case_id')) {
            $q->where('verification_case_id', $c);
        }
        if ($u = $request->input('user_id')) {
            $q->where('user_id', $u);
        }
        if ($ref = $request->input('reference')) {
            $q->where('reference', $ref);
        }
        if ($s = $request->input('search')) {
            $q->where(fn ($w) => $w->where('reference', 'like', "%$s%")->orWhere('original_name', 'like', "%$s%")->orWhere('source', 'like', "%$s%"));
        }

        return Paginated::from($q->latest('id')->paginate(Paginated::perPage($request)), fn ($e) => $this->present($e));
    }

    public function show(Evidence $evidence): JsonResponse
    {
        $evidence->load(['uploader:id,name', 'reviewer:id,name', 'subject:id,name,type', 'accessLogs.user:id,name']);
        $versions = Evidence::where('reference', $evidence->reference)->orderByDesc('version')->get(['id', 'version', 'is_current', 'original_name', 'checksum', 'created_at', 'uploaded_by']);

        $this->service->logAccess($evidence, 'view', request()->user());

        return response()->json(['data' => $this->present($evidence) + [
            'checksum' => $evidence->checksum,
            'versions' => $versions,
            'access_history' => $evidence->accessLogs->take(50)->map(fn ($l) => ['user' => $l->user?->name, 'action' => $l->action, 'ip_address' => $l->ip_address, 'when' => $l->created_at]),
        ]]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'file' => self::FILE_RULES,
            'verification_case_id' => ['nullable', 'integer', 'exists:verification_cases,id'],
            'compliance_document_id' => ['nullable', 'integer', 'exists:compliance_documents,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'source' => ['required', 'string', 'max:255'],
            'notes' => ['required', 'string', 'max:5000'],
            'retention_until' => ['nullable', 'date', 'after:today'],
        ]);

        $evidence = $this->service->create($request->file('file'), $request->user(), collect($data)->except('file')->all());

        return response()->json(['data' => $this->present($evidence)], 201);
    }

    /** Corrections never overwrite: this creates version N+1 and keeps N. */
    public function newVersion(Request $request, Evidence $evidence): JsonResponse
    {
        $data = $request->validate([
            'file' => self::FILE_RULES,
            'source' => ['nullable', 'string', 'max:255'],
            'notes' => ['required', 'string', 'max:5000'],
        ]);

        $new = $this->service->newVersion($evidence, $request->file('file'), $request->user(), collect($data)->except('file')->all());

        return response()->json(['data' => $this->present($new)], 201);
    }

    public function download(Request $request, Evidence $evidence): StreamedResponse|JsonResponse
    {
        if (! $this->service->verifyIntegrity($evidence)) {
            $this->service->logAccess($evidence, 'integrity_failure', $request->user());
            AuditLogger::log('evidence.integrity_failure', $evidence, ['reference' => $evidence->reference, 'version' => $evidence->version]);

            return response()->json(['message' => 'Integrity check failed: the stored file does not match its recorded checksum.'], 409);
        }

        $this->service->logAccess($evidence, 'download', $request->user());
        AuditLogger::log('evidence.downloaded', $evidence, ['reference' => $evidence->reference]);

        return Storage::disk('local')->download($evidence->disk_path, $evidence->original_name);
    }

    public function destroy(Request $request, Evidence $evidence): JsonResponse
    {
        abort_if($evidence->retention_until && $evidence->retention_until->isFuture(), 422, 'This evidence is under retention until '.$evidence->retention_until->toDateString().'.');

        AuditLogger::log('evidence.deleted', $evidence, ['reference' => $evidence->reference, 'version' => $evidence->version]);
        $evidence->delete(); // soft delete; file kept until the retention purge job runs

        return response()->json(['message' => 'Evidence removed.']);
    }

    private function present(Evidence $e): array
    {
        return [
            'id' => $e->id,
            'reference' => $e->reference,
            'version' => $e->version,
            'label' => $e->reference.' v'.$e->version,
            'is_current' => $e->is_current,
            'original_name' => $e->original_name,
            'mime' => $e->mime,
            'size' => $e->size,
            'source' => $e->source,
            'notes' => $e->notes,
            'subject' => $e->subject?->name,
            'uploaded_by' => $e->uploader?->name,
            'reviewed_by' => $e->reviewer?->name,
            'retention_until' => $e->retention_until?->toDateString(),
            'verification_case_id' => $e->verification_case_id,
            'created_at' => $e->created_at,
        ];
    }
}
