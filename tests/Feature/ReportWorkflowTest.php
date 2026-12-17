<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Report;
use App\Models\ResponsibleEntity;
use App\Models\Role;
use App\Models\Sector;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ResponsibleEntitySeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SectorSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportWorkflowTest extends TestCase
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
            SettingSeeder::class,
        ]);
    }

    protected function createUser(UserRole $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role->value)->first());

        return $user;
    }

    public function test_citizen_can_create_report_with_image_and_auto_generated_code(): void
    {
        Storage::fake('public');

        $citizen = $this->createUser(UserRole::CIUDADANO);
        $category = Category::first();
        $sector = Sector::first();

        $response = $this->actingAs($citizen)->post(route('reports.store'), [
            'title' => 'Fuga de agua potable en avenida principal',
            'category_id' => $category->id,
            'sector_id' => $sector->id,
            'description' => 'Se observa fuga continua de agua en la esquina desde hace dos días.',
            'address_reference' => 'Av. Giovanni Calles y Calle 9 de Agosto',
            'latitude' => '-0.0985000',
            'longitude' => '-78.4231000',
            'priority' => 'alta',
            'is_public' => '1',
            'images' => [
                UploadedFile::fake()->create('evidencia.jpg', 120, 'image/jpeg'),
            ],
        ]);

        $report = Report::first();
        $this->assertNotNull($report);
        $this->assertMatchesRegularExpression('/^CT-\d{4}-\d{5}$/', $report->code);
        $this->assertSame(ReportStatus::PENDIENTE, $report->status);
        $this->assertCount(1, $report->images);
        $this->assertCount(1, $report->statusHistories);

        $response->assertRedirect(route('reports.show', $report));
    }

    public function test_marking_report_as_resolved_requires_explicit_confirmation(): void
    {
        $citizen = $this->createUser(UserRole::CIUDADANO);
        $rep = $this->createUser(UserRole::REPRESENTANTE);

        $report = Report::factory()->create([
            'user_id' => $citizen->id,
            'category_id' => Category::first()->id,
            'sector_id' => Sector::first()->id,
            'status' => ReportStatus::EN_PROCESO,
        ]);

        $failResponse = $this->actingAs($rep)->patch(route('reports.status.update', $report), [
            'status' => ReportStatus::RESUELTO->value,
            'observations' => 'Intento sin confirmación explícita.',
        ]);

        $failResponse->assertSessionHasErrors('confirm_resolution');
        $this->assertSame(ReportStatus::EN_PROCESO, $report->fresh()->status);

        $okResponse = $this->actingAs($rep)->patch(route('reports.status.update', $report), [
            'status' => ReportStatus::RESUELTO->value,
            'observations' => 'Verificado en sitio con moradores del sector.',
            'confirm_resolution' => '1',
        ]);

        $okResponse->assertRedirect();
        $this->assertSame(ReportStatus::RESUELTO, $report->fresh()->status);
        $this->assertNotNull($report->fresh()->resolved_at);
        $this->assertSame($rep->id, $report->fresh()->resolved_confirmed_by);
    }

    public function test_representative_can_assign_responsible_entity(): void
    {
        $citizen = $this->createUser(UserRole::CIUDADANO);
        $rep = $this->createUser(UserRole::REPRESENTANTE);
        $entity = ResponsibleEntity::first();

        $report = Report::factory()->create([
            'user_id' => $citizen->id,
            'category_id' => Category::first()->id,
            'sector_id' => Sector::first()->id,
            'status' => ReportStatus::VALIDADO,
        ]);

        $response = $this->actingAs($rep)->post(route('reports.assign-entity', $report), [
            'responsible_entity_id' => $entity->id,
            'management_channel' => 'Oficio comunitario',
            'reference_document' => 'OF-CAL-001',
            'management_notes' => 'Se remitió el expediente técnico a la entidad.',
        ]);

        $response->assertRedirect();
        $this->assertSame($entity->id, $report->fresh()->responsible_entity_id);
        $this->assertSame(ReportStatus::REMITIDO, $report->fresh()->status);
        $this->assertCount(1, $report->assignments);
    }
}
