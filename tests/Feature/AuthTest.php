<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\Sector;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SectorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolePermissionSeeder::class, SectorSeeder::class]);
    }

    public function test_citizen_can_register_and_is_assigned_citizen_role(): void
    {
        $sector = Sector::first();

        $response = $this->post(route('register.store'), [
            'name' => 'Ana Lucía Torres',
            'email' => 'ana.torres@example.com',
            'phone' => '0991234567',
            'sector_id' => $sector->id,
            'address' => 'Av. Carapungo y Calle 3',
            'password' => 'ClaveSegura123',
            'password_confirmation' => 'ClaveSegura123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'ana.torres@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole(UserRole::CIUDADANO));
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Secret2027!'),
        ]);
        $user->roles()->attach(Role::where('name', UserRole::CIUDADANO->value)->first());

        $response = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'Secret2027!',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Secret2027!'),
            'is_active' => false,
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'Secret2027!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
