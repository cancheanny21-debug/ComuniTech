<?php

namespace Tests\Feature;

use App\Enums\AnnouncementType;
use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Report;
use App\Models\Role;
use App\Models\Sector;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SectorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportAndAnnouncementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolePermissionSeeder::class, CategorySeeder::class, SectorSeeder::class]);
    }

    public function test_representative_can_export_pdf_and_excel(): void
    {
        $rep = User::factory()->create();
        $rep->roles()->attach(Role::where('name', UserRole::REPRESENTANTE->value)->first());

        $citizen = User::factory()->create();
        $citizen->roles()->attach(Role::where('name', UserRole::CIUDADANO->value)->first());

        Report::factory()->create([
            'user_id' => $citizen->id,
            'category_id' => Category::first()->id,
            'sector_id' => Sector::first()->id,
        ]);

        $pdfResponse = $this->actingAs($rep)->get(route('exports.pdf'));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');

        $excelResponse = $this->actingAs($rep)->get(route('exports.excel'));
        $excelResponse->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            $excelResponse->headers->get('content-type')
        );
    }

    public function test_representative_can_publish_announcement_and_notify_citizens(): void
    {
        $rep = User::factory()->create();
        $rep->roles()->attach(Role::where('name', UserRole::REPRESENTANTE->value)->first());

        $citizen = User::factory()->create();
        $citizen->roles()->attach(Role::where('name', UserRole::CIUDADANO->value)->first());

        $response = $this->actingAs($rep)->post(route('announcements.store'), [
            'title' => 'Corte programado en Carapungo',
            'type' => AnnouncementType::CORTE_AGUA->value,
            'content' => 'Mantenimiento preventivo programado para el sábado.',
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('announcements.index'));
        $this->assertDatabaseHas('announcements', ['title' => 'Corte programado en Carapungo']);
        $this->assertSame(1, $citizen->notifications()->count());
        $this->assertInstanceOf(Announcement::class, Announcement::first());
    }
}
