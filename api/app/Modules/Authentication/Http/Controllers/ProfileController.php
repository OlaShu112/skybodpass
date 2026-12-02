<?php

namespace App\Modules\Authentication\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Authentication\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

/** The signed-in user's own account: edit profile (name, phone, photo) and change password. */
class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->present($request->user())]);
    }

    /** POST (multipart) so the photo can be uploaded with the details. Email is not editable here. */
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+()\-\s]{7,20}$/'],
            'avatar' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
            'remove_avatar' => ['boolean'],
        ], ['phone.regex' => 'Enter a valid phone number, e.g. +44 7879 000000.']);

        $user = $request->user();
        $old = $user->avatar_path;

        $user->name = trim($data['name']);
        $user->phone = isset($data['phone']) ? trim($data['phone']) : null;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $user->avatar_path = $file->storeAs('avatars', $user->id.'-'.bin2hex(random_bytes(8)).'.'.($file->guessExtension() ?: 'png'), 'public');
        } elseif ($request->boolean('remove_avatar')) {
            $user->avatar_path = null;
        }

        $user->save();

        if ($old && $old !== $user->avatar_path) {
            Storage::disk('public')->delete($old);
        }

        AuditLogger::log('profile.updated', $user, ['avatar_changed' => $old !== $user->avatar_path]);

        return response()->json(['data' => $this->present($user)]);
    }

    public function password(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(10)->letters()->mixedCase()->numbers()],
        ], [
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.different' => 'The new password must be different from your current password.',
        ]);

        $user = $request->user();
        $user->password = $data['password']; // hashed by the model cast
        $user->save();

        // Sign out every other device; keep this session.
        DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
        $user->tokens()->delete();

        AuditLogger::log('profile.password_changed', $user);

        return response()->json(['message' => 'Password changed. Other devices have been signed out.']);
    }

    private function present(User $user): array
    {
        return $user->only(['id', 'name', 'email', 'phone', 'type']) + ['avatar_url' => $user->avatarUrl()];
    }
}
