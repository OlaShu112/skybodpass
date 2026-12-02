<?php

namespace App\Modules\Compliance\Services;

use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Authentication\Models\User;
use App\Modules\Compliance\Models\Evidence;
use App\Modules\Compliance\Models\EvidenceAccessLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Evidence is append-only. A correction creates a NEW version (same reference, version + 1);
 * previous versions are kept, with checksums so tampering is detectable.
 */
class EvidenceService
{
    private const DISK = 'local'; // private disk (storage/app/private), never publicly served

    public function create(UploadedFile $file, User $actor, array $attrs): Evidence
    {
        return DB::transaction(function () use ($file, $actor, $attrs) {
            // Temporary unique reference; replaced with EV-YYYY-000001 once the id is known.
            $evidence = Evidence::create($this->fileAttrs($file, 'pending') + $attrs + [
                'reference' => 'tmp-'.Str::uuid(),
                'version' => 1,
                'uploaded_by' => $actor->id,
            ]);

            $reference = sprintf('EV-%s-%06d', now()->format('Y'), $evidence->id);
            $path = $this->store($file, $reference, 1);
            $evidence->update(['reference' => $reference, 'disk_path' => $path]);

            AuditLogger::log('evidence.uploaded', $evidence, ['reference' => $reference]);

            return $evidence;
        });
    }

    public function newVersion(Evidence $current, UploadedFile $file, User $actor, array $attrs): Evidence
    {
        abort_unless($current->is_current, 422, 'Only the current version can be superseded.');

        return DB::transaction(function () use ($current, $file, $actor, $attrs) {
            $version = Evidence::withTrashed()->where('reference', $current->reference)->max('version') + 1;
            $current->update(['is_current' => false]);

            $new = Evidence::create($this->fileAttrs($file, $this->store($file, $current->reference, $version)) + $attrs + [
                'reference' => $current->reference,
                'version' => $version,
                'is_current' => true,
                'verification_case_id' => $current->verification_case_id,
                'compliance_document_id' => $current->compliance_document_id,
                'user_id' => $current->user_id,
                'source' => $attrs['source'] ?? $current->source,
                'uploaded_by' => $actor->id,
            ]);

            AuditLogger::log('evidence.versioned', $new, ['reference' => $new->reference, 'version' => $version]);

            return $new;
        });
    }

    /** Returns true when the stored file still matches its recorded SHA-256. */
    public function verifyIntegrity(Evidence $evidence): bool
    {
        $disk = Storage::disk(self::DISK);

        return $disk->exists($evidence->disk_path) && hash_file('sha256', $disk->path($evidence->disk_path)) === $evidence->checksum;
    }

    public function logAccess(Evidence $evidence, string $action, ?User $user): void
    {
        EvidenceAccessLog::create(['evidence_id' => $evidence->id, 'user_id' => $user?->id, 'action' => $action, 'ip_address' => request()->ip()]);
    }

    public function absolutePath(Evidence $evidence): string
    {
        return Storage::disk(self::DISK)->path($evidence->disk_path);
    }

    private function fileAttrs(UploadedFile $file, string $path): array
    {
        return [
            'disk_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'checksum' => hash_file('sha256', $file->getRealPath()),
        ];
    }

    private function store(UploadedFile $file, string $reference, int $version): string
    {
        $ext = $file->guessExtension() ?: 'bin';

        return $file->storeAs("evidence/$reference", "v$version-".Str::random(8).".$ext", self::DISK);
    }
}
