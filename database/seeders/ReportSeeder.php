<?php

namespace Database\Seeders;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportComment;
use App\Models\ReportStatusHistory;
use App\Models\ResponsibleEntity;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        if (Report::count() > 0) {
            return;
        }

        $citizen = User::where('email', 'ciudadano@comunitech.ec')->first() ?? User::first();
        $rep = User::where('email', 'representante@comunitech.ec')->first() ?? User::first();

        $categories = Category::all()->keyBy('slug');
        $sectors = Sector::all()->keyBy('slug');
        $entities = ResponsibleEntity::all()->keyBy('service_type');

        $demoReports = [
            [
                'title' => 'Fuga constante en tubería principal de agua potable (Demo)',
                'description' => 'Desde hace tres días existe una fuga de agua limpia en la intersección de la calle principal, generando desperdicio y lodo en la calzada peatonal.',
                'category_slug' => 'agua-potable',
                'sector_slug' => 'carapungo',
                'entity_type' => 'Agua potable',
                'address_reference' => 'Av. Giovanni Calles y Calle Duchicela',
                'latitude' => -0.0994,
                'longitude' => -78.4418,
                'priority' => ReportPriority::ALTA,
                'status' => ReportStatus::EN_PROCESO,
                'days_ago' => 14,
            ],
            [
                'title' => 'Luminarias apagadas en tramo escolar del parque central (Demo)',
                'description' => 'Cuatro postes de alumbrado público permanecen apagados desde las 18:30, dificultando el tránsito seguro de estudiantes y familias.',
                'category_slug' => 'energia-electrica',
                'sector_slug' => 'calderon-centro',
                'entity_type' => 'Energía eléctrica',
                'address_reference' => 'Calle Simón Bolívar junto al parque central',
                'latitude' => -0.0982,
                'longitude' => -78.4235,
                'priority' => ReportPriority::ALTA,
                'status' => ReportStatus::REMITIDO,
                'days_ago' => 10,
            ],
            [
                'title' => 'Bache profundo en vía de acceso a parada comunitaria (Demo)',
                'description' => 'El deterioro del asfalto tras las lluvias ha formado un bache que afecta al transporte público y vehículos del sector.',
                'category_slug' => 'infraestructura-vial',
                'sector_slug' => 'marianitas',
                'entity_type' => 'Obras públicas',
                'address_reference' => 'Calle 9 de Agosto y Pasaje Los Pinos',
                'latitude' => -0.1041,
                'longitude' => -78.4309,
                'priority' => ReportPriority::MEDIA,
                'status' => ReportStatus::VALIDADO,
                'days_ago' => 7,
            ],
            [
                'title' => 'Acumulación de residuos en esquina de contenedor barrial (Demo)',
                'description' => 'Se observa acumulación de fundas y desechos voluminosos fuera del contenedor municipal, requiriendo refuerzo de recolección.',
                'category_slug' => 'limpieza-y-medio-ambiente',
                'sector_slug' => 'zabala',
                'entity_type' => 'Recolección de residuos',
                'address_reference' => 'Entrada principal de Zabala, junto a la cancha',
                'latitude' => -0.0885,
                'longitude' => -78.4152,
                'priority' => ReportPriority::MEDIA,
                'status' => ReportStatus::RESUELTO,
                'days_ago' => 25,
            ],
            [
                'title' => 'Falta de iluminación y maleza alta en pasaje peatonal (Demo)',
                'description' => 'Espacio peatonal poco iluminado durante la noche; se solicita poda preventiva e inspección comunitaria de alumbrado.',
                'category_slug' => 'seguridad-comunitaria',
                'sector_slug' => 'san-juan-de-calderon',
                'entity_type' => 'Administración comunitaria',
                'address_reference' => 'Pasaje San Juan y Calle Quito',
                'latitude' => -0.0914,
                'longitude' => -78.4319,
                'priority' => ReportPriority::ALTA,
                'status' => ReportStatus::EN_REVISION,
                'days_ago' => 4,
            ],
            [
                'title' => 'Baja presión de agua potable en zona alta del barrio (Demo)',
                'description' => 'Vecinos reportan intermitencia y baja presión durante las mañanas en las viviendas de la parte alta.',
                'category_slug' => 'agua-potable',
                'sector_slug' => 'llano-grande',
                'entity_type' => 'Agua potable',
                'address_reference' => 'Sector La Capilla, Llano Grande',
                'latitude' => -0.1149,
                'longitude' => -78.4372,
                'priority' => ReportPriority::CRITICA,
                'status' => ReportStatus::PENDIENTE,
                'days_ago' => 2,
            ],
            [
                'title' => 'Alcantarilla sin rejilla en intersección concurrida (Demo)',
                'description' => 'Falta la rejilla metálica de sumidero pluvial, representando riesgo para peatones y ciclistas.',
                'category_slug' => 'infraestructura-vial',
                'sector_slug' => 'bellavista-de-calderon',
                'entity_type' => 'Obras públicas',
                'address_reference' => 'Calle Bellavista y Av. Padre Luis Vaccari',
                'latitude' => -0.0947,
                'longitude' => -78.4114,
                'priority' => ReportPriority::CRITICA,
                'status' => ReportStatus::EN_PROCESO,
                'days_ago' => 18,
            ],
            [
                'title' => 'Solicitud de mantenimiento de bancas en espacio recreativo (Demo)',
                'description' => 'Las bancas de madera del área recreativa presentan deterioro por humedad y requieren reparación.',
                'category_slug' => 'otros-problemas',
                'sector_slug' => 'san-jose-de-moran',
                'entity_type' => 'Administración comunitaria',
                'address_reference' => 'Parque comunitario San José de Morán',
                'latitude' => -0.0849,
                'longitude' => -78.4281,
                'priority' => ReportPriority::BAJA,
                'status' => ReportStatus::RESUELTO,
                'days_ago' => 38,
            ],
        ];

        $year = now()->format('Y');
        foreach ($demoReports as $index => $item) {
            $category = $categories->get($item['category_slug']) ?? $categories->first();
            $sector = $sectors->get($item['sector_slug']) ?? $sectors->first();
            $entity = $entities->get($item['entity_type']);
            $reportedAt = now()->subDays($item['days_ago']);
            $isResolved = $item['status'] === ReportStatus::RESUELTO;

            $report = Report::create([
                'code' => 'CT-' . $year . '-' . str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT),
                'title' => $item['title'],
                'description' => $item['description'],
                'category_id' => $category->id,
                'sector_id' => $sector->id,
                'user_id' => $citizen->id,
                'responsible_entity_id' => in_array($item['status'], [ReportStatus::REMITIDO, ReportStatus::EN_PROCESO, ReportStatus::RESUELTO]) ? $entity?->id : null,
                'address_reference' => $item['address_reference'],
                'latitude' => $item['latitude'],
                'longitude' => $item['longitude'],
                'is_public' => true,
                'show_exact_location' => false,
                'priority' => $item['priority'],
                'status' => $item['status'],
                'observations' => 'Registro de demostración para validación académica del sistema ComuniTech.',
                'reported_at' => $reportedAt,
                'resolved_at' => $isResolved ? $reportedAt->copy()->addDays(5) : null,
                'resolved_confirmed_by' => $isResolved ? $rep->id : null,
            ]);

            ReportStatusHistory::create([
                'report_id' => $report->id,
                'user_id' => $citizen->id,
                'previous_status' => null,
                'new_status' => ReportStatus::PENDIENTE,
                'observations' => 'Reporte registrado por el ciudadano en la plataforma.',
                'changed_at' => $reportedAt,
            ]);

            if ($item['status'] !== ReportStatus::PENDIENTE) {
                ReportStatusHistory::create([
                    'report_id' => $report->id,
                    'user_id' => $rep->id,
                    'previous_status' => ReportStatus::PENDIENTE,
                    'new_status' => $item['status'],
                    'observations' => 'Actualización de seguimiento registrada por el representante comunitario.',
                    'changed_at' => $reportedAt->copy()->addDays(1),
                ]);
            }

            if ($report->responsible_entity_id && $entity) {
                ReportAssignment::create([
                    'report_id' => $report->id,
                    'responsible_entity_id' => $entity->id,
                    'assigned_by' => $rep->id,
                    'management_channel' => 'Oficio comunitario / Gestión presencial (Demo)',
                    'reference_document' => 'OF-CAL-' . str_pad((string) ($index + 10), 4, '0', STR_PAD_LEFT),
                    'management_notes' => 'Gestión registrada para seguimiento ante ' . $entity->name . '.',
                    'assigned_at' => $reportedAt->copy()->addDays(1),
                ]);
            }

            ReportComment::create([
                'report_id' => $report->id,
                'user_id' => $rep->id,
                'body' => 'Gracias por reportar esta situación. Se mantiene seguimiento activo desde la coordinación comunitaria.',
                'is_internal' => false,
            ]);
        }
    }
}
