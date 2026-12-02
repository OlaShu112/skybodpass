<?php

namespace Tests\Feature;

use App\Modules\Authentication\Models\User;
use App\Modules\Compliance\Models\ComplianceDocument;
use App\Modules\Compliance\Models\DocumentType;
use App\Modules\Compliance\Models\VerificationCase;
use App\Modules\Compliance\Services\ComplianceStatusService;
use App\Modules\Security\Models\Role;
use App\Modules\Security\Models\RoleAssignment;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function userWithRole(string $slug, string $type = 'staff'): User
    {
        $user = User::create(['name' => $slug, 'email' => "$slug@example.test", 'password' => 'password-123456', 'type' => $type]);
        RoleAssignment::create(['user_id' => $user->id, 'role_id' => Role::where('slug', $slug)->value('id')]);

        return $user;
    }

    public function test_super_admin_can_create_a_role_and_assign_it(): void
    {
        $admin = $this->userWithRole('super-admin', 'administrator');
        $target = User::create(['name' => 'Target', 'email' => 't@example.test', 'password' => 'password-123456', 'type' => 'staff']);

        $permIds = \App\Modules\Security\Models\Permission::whereIn('key', ['admin.access', 'dashboard.view', 'users.view'])->pluck('id')->all();

        $roleId = $this->actingAs($admin)->postJson('/api/admin/roles', ['name' => 'Viewer', 'permission_ids' => $permIds])
            ->assertCreated()->json('data.id');

        $this->actingAs($admin)->postJson('/api/admin/role-assignments', ['user_id' => $target->id, 'role_id' => $roleId])->assertCreated();

        $this->assertTrue($target->fresh()->hasPermission('users.view'));
        $this->assertFalse($target->fresh()->hasPermission('users.delete'));
    }

    public function test_user_without_permission_is_forbidden(): void
    {
        $officer = $this->userWithRole('compliance-officer');

        $this->actingAs($officer)->getJson('/api/admin/users')->assertForbidden();
        $this->actingAs($officer)->postJson('/api/admin/roles', ['name' => 'X'])->assertForbidden();
    }

    public function test_rejecting_a_document_requires_a_reason(): void
    {
        $officer = $this->userWithRole('compliance-officer');
        $case = $this->makeCase();

        $this->actingAs($officer)->postJson("/api/admin/compliance/queue/{$case->id}/reject", [])->assertUnprocessable();
        $this->actingAs($officer)->postJson("/api/admin/compliance/queue/{$case->id}/reject", ['reason' => 'Document is illegible'])->assertOk();

        $this->assertSame('rejected', $case->fresh()->status);
        $this->assertSame('red', $case->applicant->fresh()->compliance_status);
    }

    public function test_traffic_light_statuses(): void
    {
        $type = DocumentType::create(['name' => 'DBS', 'applies_to' => 'worker', 'is_mandatory' => true, 'is_critical' => true]);
        $svc = app(ComplianceStatusService::class);
        $worker = User::create(['name' => 'W', 'email' => 'w@example.test', 'password' => 'password-123456', 'type' => 'worker']);

        $this->assertSame('grey', $svc->evaluate($worker)['status']); // nothing submitted

        $doc = ComplianceDocument::create(['user_id' => $worker->id, 'document_type_id' => $type->id, 'status' => 'verified', 'expires_at' => now()->addYear()]);
        $this->assertSame('green', $svc->evaluate($worker)['status']);

        $doc->update(['expires_at' => now()->addDays(10)]);
        $this->assertSame('amber', $svc->evaluate($worker)['status']); // expiring soon

        $doc->update(['expires_at' => now()->subDay()]);
        $this->assertSame('red', $svc->evaluate($worker)['status']); // expired mandatory
    }

    public function test_territory_overlap_is_rejected(): void
    {
        $admin = $this->userWithRole('super-admin', 'administrator');
        $a = \App\Modules\Tenancy\Models\Tenant::create(['type' => 'franchise', 'name' => 'A', 'slug' => 'a', 'status' => 'active']);
        $b = \App\Modules\Tenancy\Models\Tenant::create(['type' => 'franchise', 'name' => 'B', 'slug' => 'b', 'status' => 'active']);

        $this->actingAs($admin)->postJson('/api/admin/territories', ['tenant_id' => $a->id, 'name' => 'A1', 'postcodes' => ['B1', 'B2']])->assertCreated();
        $this->actingAs($admin)->postJson('/api/admin/territories', ['tenant_id' => $b->id, 'name' => 'B1', 'postcodes' => ['b1 2aa']])->assertUnprocessable();
        $this->actingAs($admin)->postJson('/api/admin/territories', ['tenant_id' => $b->id, 'name' => 'B15', 'postcodes' => ['B15']])->assertCreated(); // B15 is not B1
    }

    private function makeCase(): VerificationCase
    {
        $type = DocumentType::create(['name' => 'Right to work', 'applies_to' => 'worker', 'is_mandatory' => true, 'is_critical' => true]);
        $worker = User::create(['name' => 'Carer', 'email' => 'c@example.test', 'password' => 'password-123456', 'type' => 'worker']);
        $doc = ComplianceDocument::create(['user_id' => $worker->id, 'document_type_id' => $type->id, 'status' => 'pending']);

        return VerificationCase::create(['reference' => 'VC-000001', 'compliance_document_id' => $doc->id, 'user_id' => $worker->id]);
    }
}
