<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\ResponsibleEntity;
use App\Models\Role;
use App\Models\Sector;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ResponsibleEntitySeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SectorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RolePermissionSeeder::class,
            CategorySeeder::class,
            SectorSeeder::class,
            ResponsibleEntitySeeder::class,
        ]);
    }

    protected function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('name', UserRole::ADMINISTRADOR->value)->first());

        return $admin;
    }

    public function test_admin_can_create_and_update_category_sector_and_entity(): void
    {
        $admin = $this->createAdmin();

        $category = Category::first();
        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => $category->name . ' Actualizada',
            'description' => 'Descripción actualizada',
            'icon' => $category->icon,
            'color' => '#2563EB',
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => $category->name . ' Actualizada']);

        $sector = Sector::first();
        $this->actingAs($admin)->put(route('admin.sectors.update', $sector), [
            'name' => $sector->name . ' Norte',
            'description' => 'Sector actualizado',
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('sectors', ['id' => $sector->id, 'name' => $sector->name . ' Norte']);

        $entity = ResponsibleEntity::first();
        $this->actingAs($admin)->put(route('admin.entities.update', $entity), [
            'name' => $entity->name,
            'service_type' => $entity->service_type,
            'phone' => '022820001',
            'email' => 'actualizado@example.ec',
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('responsible_entities', ['id' => $entity->id, 'phone' => '022820001']);
    }
}
