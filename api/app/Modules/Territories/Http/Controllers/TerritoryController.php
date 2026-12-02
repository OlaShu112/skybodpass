<?php

namespace App\Modules\Territories\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Platform\Support\Paginated;
use App\Modules\Territories\Models\Territory;
use App\Modules\Territories\Services\PostcodeOverlap;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TerritoryController extends Controller
{
    public function __construct(private PostcodeOverlap $overlap) {}

    public function index(Request $request): array
    {
        $q = Territory::withoutGlobalScopes()->with('tenant:id,name');

        if ($t = $request->input('tenant_id')) {
            $q->where('tenant_id', $t);
        }
        if ($status = $request->input('status')) {
            $q->where('status', $status);
        }
        if ($s = $request->input('search')) {
            $q->where('name', 'like', "%$s%");
        }
        [$col, $dir] = Paginated::sort($request, ['name', 'status', 'created_at'], 'name', 'asc');

        return Paginated::from($q->orderBy($col, $dir)->paginate(Paginated::perPage($request)), fn ($t) => $this->present($t));
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => $this->present(Territory::withoutGlobalScopes()->with('tenant:id,name')->findOrFail($id))]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $this->assertNoOverlap($data['postcodes'] ?? []);

        $territory = Territory::create($data);
        AuditLogger::log('territory.created', $territory);

        return response()->json(['data' => $this->present($territory->load('tenant:id,name'))], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $territory = Territory::withoutGlobalScopes()->findOrFail($id);
        $data = $this->validated($request);
        $this->assertNoOverlap($data['postcodes'] ?? [], $territory->id);

        $territory->update($data);
        AuditLogger::log('territory.updated', $territory);

        return response()->json(['data' => $this->present($territory->load('tenant:id,name'))]);
    }

    public function destroy(int $id): JsonResponse
    {
        $territory = Territory::withoutGlobalScopes()->findOrFail($id);
        AuditLogger::log('territory.deleted', $territory, ['name' => $territory->name]);
        $territory->delete();

        return response()->json(['message' => 'Territory deleted.']);
    }

    /** Check postcodes for overlap without saving (used by the form as the user types). */
    public function checkOverlap(Request $request): JsonResponse
    {
        $data = $request->validate(['postcodes' => ['required', 'array'], 'postcodes.*' => ['string'], 'ignore_id' => ['nullable', 'integer']]);

        return response()->json(['conflicts' => $this->overlap->conflicts($data['postcodes'], $data['ignore_id'] ?? null)]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'tenant_id' => ['required', 'integer', Rule::exists('tenants', 'id')->where('type', 'franchise')],
            'name' => ['required', 'string', 'max:255'],
            'postcodes' => ['nullable', 'array'],
            'postcodes.*' => ['string', 'max:12'],
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ]);

        // Accept a comma/newline separated string from simple form fields too.
        $data['postcodes'] = array_values(array_unique(array_map([PostcodeOverlap::class, 'normalise'], $data['postcodes'] ?? [])));

        return $data;
    }

    private function assertNoOverlap(array $postcodes, ?int $ignoreId = null): void
    {
        $conflicts = $this->overlap->conflicts($postcodes, $ignoreId);

        if ($conflicts) {
            abort(response()->json(['message' => 'These postcodes overlap another territory.', 'conflicts' => $conflicts], 422));
        }
    }

    private function present(Territory $t): array
    {
        return [
            'id' => $t->id,
            'tenant_id' => $t->tenant_id,
            'franchise' => $t->tenant?->name,
            'name' => $t->name,
            'postcodes' => $t->postcodes ?? [],
            'postcodes_text' => implode(', ', $t->postcodes ?? []),
            'status' => $t->status,
            'created_at' => $t->created_at,
        ];
    }
}
