<?php

namespace App\Modules\Authentication\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Authentication\Models\User;
use App\Modules\Platform\Support\Paginated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const SORTABLE = ['name', 'email', 'type', 'status', 'created_at', 'last_login_at', 'compliance_status'];

    public function index(Request $request): array
    {
        $q = User::query()->with('roles:id,name');

        if ($type = $request->input('type')) {
            $q->whereIn('type', explode(',', $type));
        }
        if ($status = $request->input('status')) {
            $q->where('status', $status);
        }
        if ($cs = $request->input('compliance_status')) {
            $q->where('compliance_status', $cs);
        }
        if ($s = $request->input('search')) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
        }

        [$col, $dir] = Paginated::sort($request, self::SORTABLE, 'created_at');

        return Paginated::from($q->orderBy($col, $dir)->paginate(Paginated::perPage($request)), fn (User $u) => $this->present($u));
    }

    public function show(User $user): JsonResponse
    {
        return response()->json(['data' => $this->present($user->load('roles:id,name'))]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10'],
            'type' => ['required', Rule::in(User::TYPES)],
            'status' => ['sometimes', Rule::in(['active', 'suspended'])],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = User::create($data);
        AuditLogger::log('user.created', $user, ['type' => $user->type]);

        return response()->json(['data' => $this->present($user)], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:10'],
            'type' => ['required', Rule::in(User::TYPES)],
            'status' => ['sometimes', Rule::in(['active', 'suspended', 'terminated'])],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }
        if ($user->id === $request->user()->id) {
            unset($data['status']); // cannot change own status
        }

        $user->update($data);
        AuditLogger::log('user.updated', $user, ['fields' => array_keys($data)]);

        return response()->json(['data' => $this->present($user->load('roles:id,name'))]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        abort_if($user->id === $request->user()->id, 422, 'You cannot delete your own account.');
        abort_if($user->isSuperAdmin(), 422, 'Remove the Super Admin role before deleting this account.');

        AuditLogger::log('user.deleted', $user, ['email' => $user->email]);
        $this->revokeAccess($user);
        $user->delete();

        return response()->json(['message' => 'User deleted.']);
    }

    public function suspend(Request $request, User $user): JsonResponse
    {
        abort_if($user->id === $request->user()->id, 422, 'You cannot suspend your own account.');
        abort_if($user->isSuperAdmin(), 422, 'A Super Admin account cannot be suspended.');

        $user->update(['status' => 'suspended']);
        $this->revokeAccess($user);
        AuditLogger::log('user.suspended', $user);

        return response()->json(['data' => $this->present($user)]);
    }

    public function reactivate(User $user): JsonResponse
    {
        $user->update(['status' => 'active']);
        AuditLogger::log('user.reactivated', $user);

        return response()->json(['data' => $this->present($user)]);
    }

    private function revokeAccess(User $user): void
    {
        DB::table('sessions')->where('user_id', $user->id)->delete();
        $user->tokens()->delete();
    }

    private function present(User $u): array
    {
        return [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'type' => $u->type,
            'status' => $u->status,
            'compliance_status' => $u->compliance_status,
            'compliance_score' => $u->compliance_score,
            'roles' => $u->relationLoaded('roles') ? $u->roles->pluck('name')->implode(', ') : null,
            'last_login_at' => $u->last_login_at,
            'created_at' => $u->created_at,
        ];
    }
}
