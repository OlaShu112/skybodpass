<?php

namespace Tests\Feature;

use App\Modules\Authentication\Models\User;
use App\Modules\Security\Models\Role;
use App\Modules\Security\Models\RoleAssignment;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function user(string $roleSlug): User
    {
        $u = User::create(['name' => $roleSlug, 'email' => "$roleSlug@example.test", 'password' => 'Old-password-1', 'type' => 'staff']);
        RoleAssignment::create(['user_id' => $u->id, 'role_id' => Role::where('slug', $roleSlug)->value('id')]);

        return $u;
    }

    public function test_public_settings_need_no_login_and_have_defaults(): void
    {
        $this->getJson('/api/public/settings')->assertOk()->assertJsonPath('data.app_title', 'Skybod Care Pass')->assertJsonPath('data.app_logo_url', null);
    }

    public function test_super_admin_updates_branding_and_uploads_a_logo(): void
    {
        Storage::fake('public');
        $admin = $this->user('super-admin');

        $res = $this->actingAs($admin)->post('/api/admin/settings/app', [
            'app_title' => 'Skybod Pass', 'footer_text' => 'Custom footer', 'app_logo' => UploadedFile::fake()->image('logo.png', 200, 80),
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertSame('Skybod Pass', $res->json('data.app_title'));
        $this->assertNotNull($res->json('data.app_logo_url'));
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $res->json('data.app_logo_url')));

        // removing deletes the file
        $path = str_replace('/storage/', '', $res->json('data.app_logo_url'));
        $this->actingAs($admin)->post('/api/admin/settings/app', ['app_title' => 'Skybod Pass', 'remove_app_logo' => 1], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('data.app_logo_url', null);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_officer_cannot_change_settings(): void
    {
        $officer = $this->user('compliance-officer');
        $this->actingAs($officer)->postJson('/api/admin/settings/app', ['app_title' => 'X'])->assertForbidden();
    }

    public function test_user_can_edit_own_profile_and_photo(): void
    {
        Storage::fake('public');
        $user = $this->user('compliance-officer');

        $this->actingAs($user)->post('/api/profile', ['name' => 'New Name', 'phone' => '+44 7879 060121', 'avatar' => UploadedFile::fake()->image('me.jpg', 100, 100)], ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('data.name', 'New Name')->assertJsonPath('data.phone', '+44 7879 060121');

        $this->assertNotNull($user->fresh()->avatar_path);
        $this->actingAs($user)->postJson('/api/profile', ['name' => 'N', 'phone' => 'abc'])->assertUnprocessable();
    }

    public function test_password_change_requires_current_password_and_strength(): void
    {
        $user = $this->user('compliance-officer');

        $this->actingAs($user)->putJson('/api/profile/password', ['current_password' => 'wrong', 'password' => 'New-password-123', 'password_confirmation' => 'New-password-123'])->assertUnprocessable();
        $this->actingAs($user)->putJson('/api/profile/password', ['current_password' => 'Old-password-1', 'password' => 'weak', 'password_confirmation' => 'weak'])->assertUnprocessable();
        $this->actingAs($user)->putJson('/api/profile/password', ['current_password' => 'Old-password-1', 'password' => 'New-password-123', 'password_confirmation' => 'New-password-123'])->assertOk();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('New-password-123', $user->fresh()->password));
    }
}
