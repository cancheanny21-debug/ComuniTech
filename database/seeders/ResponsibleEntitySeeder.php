<?php

namespace Database\Seeders;

use App\Models\ResponsibleEntity;
use Illuminate\Database\Seeder;

class ResponsibleEntitySeeder extends Seeder
{
    public function run(): void
    {
        $entities = [
            [
                'name' => 'EPMAPS - Agua de Quito (Zona Norte / Calderón)',
                'service_type' => 'Agua potable',
                'phone' => '1800-242-424',
                'email' => 'atencion.demo@epmaps.example.ec',
                'address' => 'Av. Mariana de Jesús y Alemania (Referencia institucional)',
                'observations' => 'Entidad encargada de abastecimiento, fugas y redes de agua potable y alcantarillado (datos de referencia para demostración).',
            ],
            [
                'name' => 'Empresa Eléctrica Quito (EEQ)',
                'service_type' => 'Energía eléctrica',
                'phone' => '136',
                'email' => 'contacto.demo@eeq.example.ec',
                'address' => 'Av. 10 de Agosto y Las Casas (Referencia institucional)',
                'observations' => 'Responsable del servicio eléctrico y alumbrado público en Calderón (datos de referencia para demostración).',
            ],
            [
                'name' => 'EPMMOP - Obras Públicas',
                'service_type' => 'Obras públicas',
                'phone' => '1800-510-510',
                'email' => 'vialidad.demo@epmmop.example.ec',
                'address' => 'Calle 9 de Octubre N26-56 (Referencia institucional)',
                'observations' => 'Mantenimiento vial, bacheo, señalización y espacio público.',
            ],
            [
                'name' => 'EMASEO EP - Aseo Quito',
                'service_type' => 'Recolección de residuos',
                'phone' => '1800-362-736',
                'email' => 'aseo.demo@emaseo.example.ec',
                'address' => 'Av. Mariscal Sucre y Mariana de Jesús (Referencia institucional)',
                'observations' => 'Recolección de residuos sólidos y limpieza de espacios públicos.',
            ],
            [
                'name' => 'GAD Parroquial de Calderón',
                'service_type' => 'Administración comunitaria',
                'phone' => '(02) 282-0000',
                'email' => 'gestion.demo@gadcalderon.example.ec',
                'address' => 'Calle Carapungo y Simón Bolívar, Calderón Centro',
                'observations' => 'Coordinación comunitaria local, seguimiento barrial y articulación interinstitucional.',
            ],
        ];

        foreach ($entities as $entity) {
            ResponsibleEntity::updateOrCreate(
                ['name' => $entity['name']],
                array_merge($entity, ['is_active' => true])
            );
        }
    }
}
