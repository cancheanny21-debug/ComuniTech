<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    protected function createUserWithRole(UserRole $roleEnum): User
    {
        $user = User::factory()->create();
        $role = Role::where('name', $roleEnum->value)->first();
        $user->roles()->attach($role);

        return $user;
    }

    public function test_guests_cannot_access_private_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('reports.create'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_citizen_cannot_access_admin_or_export_routes(): void
    {
        $citizen = $this->createUserWithRole(UserRole::CIUDADANO);

        $this->actingAs($citizen)->get(route('dashboard'))->assertOk();
        $this->actingAs($citizen)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($citizen)->get(route('exports.index'))->assertForbidden();
        $this->actingAs($citizen)->get(route('announcements.create'))->assertForbidden();
    }

    public function test_representative_can_access_exports_and_announcements_but_not_admin_settings(): void
    {
        $rep = $this->createUserWithRole(UserRole::REPRESENTANTE);

        $this->actingAs($rep)->get(route('dashboard'))->assertOk();
        $this->actingAs($rep)->get(route('exports.index'))->assertOk();
        $this->actingAs($rep)->get(route('announcements.create'))->assertOk();
        $this->actingAs($rep)->get(route('admin.settings.index'))->assertForbidden();
    }

    public function test_admin_can_access_all_management_routes(): void
    {
        $admin = $this->createUserWithRole(UserRole::ADMINISTRADOR);

        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.entities.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.audit.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.settings.index'))->assertOk();
    }
}
