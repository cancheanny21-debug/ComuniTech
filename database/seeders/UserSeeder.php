<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $calderonCentro = Sector::where('slug', 'calderon-centro')->first();
        $carapungo = Sector::where('slug', 'carapungo')->first();
        $zabala = Sector::where('slug', 'zabala')->first();
        $marianitas = Sector::where('slug', 'marianitas')->first();

        $adminRole = Role::where('name', UserRole::ADMINISTRADOR->value)->first();
        $repRole = Role::where('name', UserRole::REPRESENTANTE->value)->first();
        $citizenRole = Role::where('name', UserRole::CIUDADANO->value)->first();

        $admin = User::updateOrCreate(
            ['email' => 'admin@comunitech.ec'],
            [
                'name' => 'Administrador ComuniTech (Demo)',
                'phone' => '0990000001',
                'address' => 'Calle Carapungo y Simón Bolívar, Calderón',
                'sector_id' => $calderonCentro?->id,
                'password' => Hash::make('ComuniTech2027!'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        if ($adminRole) {
            $admin->roles()->sync([$adminRole->id]);
        }

        $representante = User::updateOrCreate(
            ['email' => 'representante@comunitech.ec'],
            [
                'name' => 'Carlos Mendoza (Representante Demo)',
                'phone' => '0990000002',
                'address' => 'Av. Giovanni Calles y Calle 9 de Agosto, Carapungo',
                'sector_id' => $carapungo?->id,
                'password' => Hash::make('ComuniTech2027!'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        if ($repRole) {
            $representante->roles()->sync([$repRole->id]);
        }

        $ciudadano = User::updateOrCreate(
            ['email' => 'ciudadano@comunitech.ec'],
            [
                'name' => 'María Fernanda Quito (Ciudadano Demo)',
                'phone' => '0990000003',
                'address' => 'Sector Marianitas, Calderón',
                'sector_id' => $marianitas?->id,
                'password' => Hash::make('ComuniTech2027!'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        if ($citizenRole) {
            $ciudadano->roles()->sync([$citizenRole->id]);
        }

        $extraCitizens = [
            ['name' => 'Luis Alberto Paredes (Demo)', 'email' => 'luis.paredes@demo.comunitech.ec', 'sector_id' => $zabala?->id],
            ['name' => 'Sofía Gabriela Morales (Demo)', 'email' => 'sofia.morales@demo.comunitech.ec', 'sector_id' => $carapungo?->id],
            ['name' => 'Jorge Enrique Cevallos (Demo)', 'email' => 'jorge.cevallos@demo.comunitech.ec', 'sector_id' => $calderonCentro?->id],
        ];

        foreach ($extraCitizens as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'phone' => '098' . rand(1000000, 9999999),
                    'address' => 'Sector comunitario, Calderón',
                    'sector_id' => $item['sector_id'],
                    'password' => Hash::make('ComuniTech2027!'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );
            if ($citizenRole) {
                $user->roles()->sync([$citizenRole->id]);
            }
        }
    }
}
