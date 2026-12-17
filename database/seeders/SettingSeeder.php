<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'allow_public_comments',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'reportes',
                'label' => 'Permitir comentarios ciudadanos en reportes públicos',
                'description' => 'Habilita que usuarios autenticados agreguen comentarios en reportes públicos.',
            ],
            [
                'key' => 'max_report_images',
                'value' => '4',
                'type' => 'integer',
                'group' => 'reportes',
                'label' => 'Máximo de fotografías por reporte',
                'description' => 'Límite de imágenes de evidencia permitidas al registrar o editar un reporte.',
            ],
            [
                'key' => 'max_image_size_kb',
                'value' => '4096',
                'type' => 'integer',
                'group' => 'seguridad',
                'label' => 'Tamaño máximo de imagen (KB)',
                'description' => 'Límite de tamaño por archivo de evidencia fotográfica.',
            ],
            [
                'key' => 'emergency_disclaimer',
                'value' => 'ComuniTech es una plataforma de gestión comunitaria y NO sustituye los servicios oficiales de emergencia. Ante emergencias médicas, incendios o delitos en curso, comuníquese de inmediato al ECU 911.',
                'type' => 'text',
                'group' => 'seguridad',
                'label' => 'Advertencia de servicios de emergencia',
                'description' => 'Mensaje visible en la categoría de Seguridad Comunitaria y pie de página.',
            ],
            [
                'key' => 'community_name',
                'value' => 'Parroquia Calderón, Quito - Ecuador',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Nombre de la comunidad',
                'description' => 'Ubicación institucional mostrada en la plataforma e informes.',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
