<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Agua potable',
                'description' => 'Falta de agua, fugas de agua, problemas de abastecimiento y daños en tuberías.',
                'icon' => 'droplets',
                'color' => '#0284C7',
                'has_emergency_notice' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Energía eléctrica',
                'description' => 'Apagones, falta de electricidad, alumbrado público dañado y problemas eléctricos comunitarios.',
                'icon' => 'zap',
                'color' => '#D97706',
                'has_emergency_notice' => false,
                'sort_order' => 2,
            ],
            [
                'name' => 'Infraestructura vial',
                'description' => 'Calles deterioradas, baches, problemas de acceso y daños en infraestructura comunitaria.',
                'icon' => 'construction',
                'color' => '#EA580C',
                'has_emergency_notice' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Limpieza y medio ambiente',
                'description' => 'Acumulación de basura, falta de recolección, contaminación y espacios públicos deteriorados.',
                'icon' => 'leaf',
                'color' => '#16A34A',
                'has_emergency_notice' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Seguridad comunitaria',
                'description' => 'Situaciones de riesgo no urgentes, espacios inseguros y falta de iluminación.',
                'icon' => 'shield-alert',
                'color' => '#DC2626',
                'has_emergency_notice' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Otros problemas',
                'description' => 'Otras necesidades o incidencias comunitarias que no pertenecen a las categorías anteriores.',
                'icon' => 'layers',
                'color' => '#4F46E5',
                'has_emergency_notice' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                array_merge($category, [
                    'slug' => Str::slug($category['name']),
                    'is_active' => true,
                ])
            );
        }
    }
}
