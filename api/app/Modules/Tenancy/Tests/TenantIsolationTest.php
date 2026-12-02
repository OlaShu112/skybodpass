<?php

namespace App\Modules\Tenancy\Tests;

use App\Modules\Tenancy\Models\Tenant;
use App\Modules\Authentication\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_access_a_workspace_they_do_not_belong_to(): void
    {
        $mine = Tenant::create(['type' => 'franchise', 'name' => 'Mine', 'slug' => 'mine', 'status' => 'active']);
        Tenant::create(['type' => 'franchise', 'name' => 'Other', 'slug' => 'other', 'status' => 'active']);

        $user = User::create(['name' => 'T', 'email' => 't@example.test', 'password' => 'password']);
        $user->tenants()->attach($mine->id, ['role' => 'owner']);

        $this->actingAs($user, 'web');

        $this->withHeader('X-Tenant', 'mine')->getJson('/api/workspace')->assertOk();
        $this->withHeader('X-Tenant', 'other')->getJson('/api/workspace')->assertForbidden();
    }
}
