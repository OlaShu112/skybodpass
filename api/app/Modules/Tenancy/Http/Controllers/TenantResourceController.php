<?php

namespace App\Modules\Tenancy\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Platform\Support\Paginated;
use App\Modules\Tenancy\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Shared admin CRUD for franchises and independent businesses (both are tenants). */
abstract class TenantResourceController extends Controller
{
    abstract protected function type(): string;

    private function query()
    {
        return Tenant::where('type', $this->type());
    }

    public function index(Request $request): array
    {
        $q = $this->query()->withCount(['territories', 'users']);

        if ($status = $request->input('status')) {
            $q->where('status', $status);
        }
        if ($s = $request->input('search')) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('contact_email', 'like', "%$s%"));
        }

        [$col, $dir] = Paginated::sort($request, ['name', 'status', 'created_at'], 'name', 'asc');

        return Paginated::from($q->orderBy($col, $dir)->paginate(Paginated::perPage($request)), fn ($t) => $this->present($t));
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => $this->present($this->query()->withCount(['territories', 'users'])->findOrFail($id))]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $head = Tenant::where('type', Tenant::TYPE_HEAD_OFFICE)->first();

        $tenant = Tenant::create($data + [
            'type' => $this->type(),
            'slug' => $this->uniqueSlug($data['name']),
            'parent_id' => $this->type() === Tenant::TYPE_FRANCHISE ? $head?->id : null,
            'status' => $data['status'] ?? Tenant::STATUS_PENDING,
        ]);
        AuditLogger::log($this->type().'.created', $tenant);

        return response()->json(['data' => $this->present($tenant)], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $tenant = $this->query()->findOrFail($id);
        $tenant->update($this->validated($request));
        AuditLogger::log($this->type().'.updated', $tenant);

        return response()->json(['data' => $this->present($tenant)]);
    }

    public function destroy(int $id): JsonResponse
    {
        $tenant = $this->query()->findOrFail($id);
        abort_if($tenant->users()->exists(), 422, 'Remove or reassign this organisation\'s users before deleting it.');

        AuditLogger::log($this->type().'.deleted', $tenant, ['name' => $tenant->name]);
        $tenant->delete();

        return response()->json(['message' => 'Deleted.']);
    }

    /** Approve, suspend or reactivate. */
    public function status(Request $request, int $id): JsonResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['pending', 'active', 'suspended'])]]);
        $tenant = $this->query()->findOrFail($id);

        $tenant->update($data);
        AuditLogger::log($this->type().'.status_changed', $tenant, $data);

        return response()->json(['data' => $this->present($tenant)]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', Rule::in(['pending', 'active', 'suspended'])],
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'organisation';
        $slug = $base;
        for ($i = 2; Tenant::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }

    private function present(Tenant $t): array
    {
        return [
            'id' => $t->id,
            'name' => $t->name,
            'slug' => $t->slug,
            'status' => $t->status,
            'contact_email' => $t->contact_email,
            'contact_phone' => $t->contact_phone,
            'address' => $t->address,
            'territories' => $t->territories_count ?? null,
            'users' => $t->users_count ?? null,
            'created_at' => $t->created_at,
        ];
    }
}
