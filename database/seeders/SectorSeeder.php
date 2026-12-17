<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            ['name' => 'Calderón Centro', 'latitude' => -0.0985000, 'longitude' => -78.4231000, 'description' => 'Zona central de la parroquia Calderón alrededor del parque central y mercado.'],
            ['name' => 'Carapungo', 'latitude' => -0.0998000, 'longitude' => -78.4423000, 'description' => 'Sector urbano residencial y comercial al oeste de Calderón.'],
            ['name' => 'Zabala', 'latitude' => -0.0882000, 'longitude' => -78.4148000, 'description' => 'Comunidad ubicada hacia el noreste de la parroquia Calderón.'],
            ['name' => 'San Juan de Calderón', 'latitude' => -0.0910000, 'longitude' => -78.4315000, 'description' => 'Barrio residencial y zonas de crecimiento comunitario.'],
            ['name' => 'Marianitas', 'latitude' => -0.1045000, 'longitude' => -78.4302000, 'description' => 'Sector tradicional de Calderón con alta densidad poblacional.'],
            ['name' => 'Llano Grande', 'latitude' => -0.1152000, 'longitude' => -78.4368000, 'description' => 'Comuna y barrios del sur de la parroquia Calderón.'],
            ['name' => 'Llano Chico', 'latitude' => -0.1235000, 'longitude' => -78.4441000, 'description' => 'Zona limítrofe sur con vías principales de conexión.'],
            ['name' => 'Oyacoto', 'latitude' => -0.0642000, 'longitude' => -78.3976000, 'description' => 'Comunidad rural y de tránsito norte en Calderón.'],
            ['name' => 'Bellavista de Calderón', 'latitude' => -0.0942000, 'longitude' => -78.4109000, 'description' => 'Sector residencial en expansión al este de Calderón Centro.'],
            ['name' => 'San José de Morán', 'latitude' => -0.0846000, 'longitude' => -78.4284000, 'description' => 'Barrio comunitario al norte de Carapungo y San Juan.'],
        ];

        foreach ($sectors as $sector) {
            Sector::updateOrCreate(
                ['slug' => Str::slug($sector['name'])],
                [
                    'name' => $sector['name'],
                    'slug' => Str::slug($sector['name']),
                    'description' => $sector['description'],
                    'latitude' => $sector['latitude'],
                    'longitude' => $sector['longitude'],
                    'is_active' => true,
                ]
            );
        }
    }
}
