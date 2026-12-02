<?php

namespace App\Modules\Authentication\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Authentication\Models\User;
use App\Modules\Security\Models\LoginEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->attempt($credentials)) {
            LoginEvent::record('failed', User::where('email', $credentials['email'])->value('id'), $credentials['email']);
            throw ValidationException::withMessages(['email' => 'These credentials do not match our records.']);
        }

        $user = Auth::guard('web')->user();

        if ($user->status !== 'active') {
            Auth::guard('web')->logout();
            LoginEvent::record('suspended_attempt', $user->id, $user->email);
            throw ValidationException::withMessages(['email' => 'This account is not active.']);
        }

        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();
        LoginEvent::record('login', $user->id, $user->email);

        return response()->json($this->payload($user));
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user) {
            LoginEvent::record('logout', $user->id, $user->email);
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($this->payload($request->user()));
    }

    private function payload(User $user): array
    {
        return [
            'user' => $user->only(['id', 'name', 'email', 'phone', 'type', 'status']) + ['avatar_url' => $user->avatarUrl()],
            'is_super_admin' => $user->isSuperAdmin(),
            'roles' => $user->roles()->pluck('name'),
            'permissions' => $user->permissionKeys(),
        ];
    }
}
