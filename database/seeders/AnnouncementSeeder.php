<?php

namespace Database\Seeders;

use App\Enums\AnnouncementType;
use App\Models\Announcement;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        if (Announcement::count() > 0) {
            return;
        }

        $author = User::where('email', 'representante@comunitech.ec')->first() ?? User::first();
        $carapungo = Sector::where('slug', 'carapungo')->first();
        $calderonCentro = Sector::where('slug', 'calderon-centro')->first();

        $items = [
            [
                'title' => 'Mantenimiento preventivo de red de agua potable en Carapungo (Demo)',
                'type' => AnnouncementType::CORTE_AGUA,
                'content' => "Se informa a los moradores del sector Carapungo que se realizará mantenimiento preventivo en válvulas de distribución el próximo sábado de 08:00 a 14:00.\n\nSe recomienda almacenar agua con anticipación para actividades esenciales.",
                'source' => 'EPMAPS / Coordinación Barrial (Aviso de demostración)',
                'sector_id' => $carapungo?->id,
                'is_pinned' => true,
                'days_ago' => 1,
            ],
            [
                'title' => 'Jornada comunitaria de limpieza y minga barrial en Calderón Centro (Demo)',
                'type' => AnnouncementType::LIMPIEZA,
                'content' => "Invitamos a todas las familias de Calderón Centro a participar en la minga comunitaria este domingo a partir de las 08:30 en el parque central.\n\nSe realizarán trabajos de limpieza de áreas verdes y mantenimiento de jardineras.",
                'source' => 'GAD Parroquial de Calderón (Aviso de demostración)',
                'sector_id' => $calderonCentro?->id,
                'is_pinned' => false,
                'days_ago' => 3,
            ],
            [
                'title' => 'Trabajos programados en alumbrado público y red eléctrica (Demo)',
                'type' => AnnouncementType::CORTE_ENERGIA,
                'content' => "Durante la madrugada del miércoles se ejecutarán tareas de reemplazo de luminarias LED y revisión de transformadores en puntos priorizados de la parroquia.",
                'source' => 'Empresa Eléctrica Quito / Comité Pro-Mejoras (Demostración)',
                'sector_id' => null,
                'is_pinned' => false,
                'days_ago' => 5,
            ],
            [
                'title' => 'Asamblea mensual de representantes barriales y ciudadanía (Demo)',
                'type' => AnnouncementType::REUNION,
                'content' => "Se convoca a la asamblea comunitaria para revisar el avance de los reportes priorizados del mes y coordinar nuevas gestiones ante entidades responsables.",
                'source' => 'Representación Comunitaria de Calderón (Demostración)',
                'sector_id' => $calderonCentro?->id,
                'is_pinned' => false,
                'days_ago' => 6,
            ],
        ];

        foreach ($items as $item) {
            Announcement::create([
                'title' => $item['title'],
                'slug' => Str::slug($item['title']),
                'type' => $item['type'],
                'content' => $item['content'],
                'source' => $item['source'],
                'author_id' => $author->id,
                'sector_id' => $item['sector_id'],
                'is_published' => true,
                'is_pinned' => $item['is_pinned'],
                'published_at' => now()->subDays($item['days_ago']),
            ]);
        }
    }
}
