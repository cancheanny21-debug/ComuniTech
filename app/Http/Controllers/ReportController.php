<?php

namespace App\Http\Controllers;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Http\Requests\AssignEntityRequest;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportComment;
use App\Models\ReportImage;
use App\Models\ReportStatusHistory;
use App\Models\ResponsibleEntity;
use App\Models\Sector;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\ReportCommentAddedNotification;
use App\Notifications\ReportRegisteredNotification;
use App\Notifications\ReportStatusChangedNotification;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Report::with(['category', 'sector', 'user', 'responsibleEntity', 'images'])
            ->latest('reported_at');

        if ($user->isCitizen()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('address_reference', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('sector_id')) {
            $query->where('sector_id', $request->integer('sector_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->string('priority'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('reported_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('reported_at', '<=', $request->date('date_to'));
        }

        $reports = $query->paginate(12)->withQueryString();
        $categories = Category::active()->get();
        $sectors = Sector::active()->orderBy('name')->get();
        $statuses = ReportStatus::cases();
        $priorities = ReportPriority::cases();

        return view('reportes.index', compact('reports', 'categories', 'sectors', 'statuses', 'priorities'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        $sectors = Sector::active()->orderBy('name')->get();
        $priorities = ReportPriority::cases();
        $emergencyDisclaimer = Setting::getValue('emergency_disclaimer');

        return view('reportes.create', compact('categories', 'sectors', 'priorities', 'emergencyDisclaimer'));
    }

    public function store(StoreReportRequest $request): RedirectResponse
    {
        $user = $request->user();

        $report = DB::transaction(function () use ($request, $user) {
            $report = Report::create([
                'code' => Report::generateCode(),
                'title' => $request->string('title'),
                'description' => $request->string('description'),
                'category_id' => $request->integer('category_id'),
                'sector_id' => $request->integer('sector_id'),
                'user_id' => $user->id,
                'address_reference' => $request->string('address_reference'),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'is_public' => $request->boolean('is_public', true),
                'show_exact_location' => $request->boolean('show_exact_location', false),
                'priority' => $request->input('priority', ReportPriority::MEDIA->value),
                'status' => ReportStatus::PENDIENTE,
                'reported_at' => now(),
            ]);

            ReportStatusHistory::create([
                'report_id' => $report->id,
                'user_id' => $user->id,
                'previous_status' => null,
                'new_status' => ReportStatus::PENDIENTE,
                'observations' => 'Reporte registrado por el ciudadano en la plataforma.',
                'changed_at' => now(),
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store("reports/{$report->id}", 'public');
                    ReportImage::create([
                        'report_id' => $report->id,
                        'file_path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'is_primary' => $index === 0,
                    ]);
                }
            }

            return $report;
        });

        AuditService::log('report.created', "Registro del reporte {$report->code}.", $report, null, [
            'code' => $report->code,
            'title' => $report->title,
        ]);

        // Notificar al ciudadano y a representantes/administradores
        $user->notify(new ReportRegisteredNotification($report));
        $staff = User::whereHas('roles', fn ($q) => $q->whereIn('name', [
            UserRole::REPRESENTANTE->value,
            UserRole::ADMINISTRADOR->value,
        ]))->where('id', '!=', $user->id)->get();

        if ($staff->isNotEmpty()) {
            Notification::send($staff, new ReportRegisteredNotification($report));
        }

        return redirect()->route('reports.show', $report)
            ->with('success', "Reporte {$report->code} registrado correctamente.");
    }

    public function show(Report $report)
    {
        $this->authorize('view', $report);

        $report->load([
            'category',
            'sector',
            'user',
            'responsibleEntity',
            'resolvedConfirmedBy',
            'images',
            'statusHistories.user',
            'assignments.responsibleEntity',
            'assignments.assignedByUser',
            'comments.user',
        ]);

        $entities = ResponsibleEntity::active()->get();
        $statuses = ReportStatus::cases();
        $priorities = ReportPriority::cases();
        $allowComments = (bool) Setting::getValue('allow_public_comments', '1');

        return view('reportes.show', compact('report', 'entities', 'statuses', 'priorities', 'allowComments'));
    }

    public function edit(Report $report)
    {
        $this->authorize('update', $report);

        $report->load('images');
        $categories = Category::active()->get();
        $sectors = Sector::active()->orderBy('name')->get();
        $priorities = ReportPriority::cases();

        return view('reportes.edit', compact('report', 'categories', 'sectors', 'priorities'));
    }

    public function update(UpdateReportRequest $request, Report $report): RedirectResponse
    {
        $this->authorize('update', $report);

        $old = $report->only(['title', 'category_id', 'sector_id', 'priority']);

        DB::transaction(function () use ($request, $report) {
            $report->update([
                'title' => $request->string('title'),
                'category_id' => $request->integer('category_id'),
                'sector_id' => $request->integer('sector_id'),
                'description' => $request->string('description'),
                'address_reference' => $request->string('address_reference'),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'is_public' => $request->boolean('is_public', true),
                'show_exact_location' => $request->boolean('show_exact_location', false),
                'priority' => $request->input('priority', $report->priority->value),
            ]);

            if ($request->hasFile('images')) {
                $existingCount = $report->images()->count();
                $maxImages = (int) Setting::getValue('max_report_images', 4);

                foreach ($request->file('images') as $index => $file) {
                    if ($existingCount + $index >= $maxImages) {
                        break;
                    }
                    $path = $file->store("reports/{$report->id}", 'public');
                    ReportImage::create([
                        'report_id' => $report->id,
                        'file_path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'is_primary' => $existingCount === 0 && $index === 0,
                    ]);
                }
            }
        });

        AuditService::log('report.updated', "Edición del reporte {$report->code}.", $report, $old, $report->only(['title', 'category_id', 'sector_id', 'priority']));

        return redirect()->route('reports.show', $report)
            ->with('success', "Reporte {$report->code} actualizado correctamente.");
    }

    public function destroy(Report $report): RedirectResponse
    {
        $this->authorize('delete', $report);

        $code = $report->code;
        $report->delete();

        AuditService::log('report.deleted', "Eliminación lógica del reporte {$code}.", $report);

        return redirect()->route('reports.index')
            ->with('success', "Reporte {$code} eliminado.");
    }

    public function updateStatus(UpdateReportStatusRequest $request, Report $report): RedirectResponse
    {
        $this->authorize('manageStatus', $report);

        $previousStatus = $report->status;
        $newStatus = ReportStatus::from($request->string('status'));
        $observations = $request->string('observations')->toString();

        DB::transaction(function () use ($request, $report, $previousStatus, $newStatus, $observations) {
            $updateData = [
                'status' => $newStatus,
                'observations' => $observations,
            ];

            if ($request->filled('priority')) {
                $updateData['priority'] = $request->string('priority');
            }

            if ($newStatus === ReportStatus::RESUELTO) {
                $updateData['resolved_at'] = now();
                $updateData['resolved_confirmed_by'] = $request->user()->id;
            }

            $report->update($updateData);

            ReportStatusHistory::create([
                'report_id' => $report->id,
                'user_id' => $request->user()->id,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'observations' => $observations,
                'changed_at' => now(),
            ]);
        });

        AuditService::log(
            'report.status_changed',
            "Cambio de estado de {$report->code}: {$previousStatus->value} -> {$newStatus->value}.",
            $report,
            ['status' => $previousStatus->value],
            ['status' => $newStatus->value, 'observations' => $observations]
        );

        if ($report->user && $report->user_id !== $request->user()->id) {
            $report->user->notify(new ReportStatusChangedNotification($report, $previousStatus, $newStatus, $observations));
        }

        return back()->with('success', "Estado del reporte {$report->code} actualizado a {$newStatus->label()}.");
    }

    public function assignEntity(AssignEntityRequest $request, Report $report): RedirectResponse
    {
        $this->authorize('assignEntity', $report);

        $entity = ResponsibleEntity::findOrFail($request->integer('responsible_entity_id'));
        $previousStatus = $report->status;

        DB::transaction(function () use ($request, $report, $entity, $previousStatus) {
            ReportAssignment::create([
                'report_id' => $report->id,
                'responsible_entity_id' => $entity->id,
                'assigned_by' => $request->user()->id,
                'management_channel' => $request->input('management_channel'),
                'reference_document' => $request->input('reference_document'),
                'management_notes' => $request->string('management_notes'),
                'assigned_at' => now(),
            ]);

            $newStatus = in_array($previousStatus, [ReportStatus::PENDIENTE, ReportStatus::EN_REVISION, ReportStatus::VALIDADO], true)
                ? ReportStatus::REMITIDO
                : $previousStatus;

            $report->update([
                'responsible_entity_id' => $entity->id,
                'status' => $newStatus,
            ]);

            if ($newStatus !== $previousStatus) {
                ReportStatusHistory::create([
                    'report_id' => $report->id,
                    'user_id' => $request->user()->id,
                    'previous_status' => $previousStatus,
                    'new_status' => $newStatus,
                    'observations' => "Gestión registrada ante {$entity->name}: {$request->string('management_notes')}",
                    'changed_at' => now(),
                ]);
            }
        });

        AuditService::log(
            'report.entity_assigned',
            "Gestión registrada ante {$entity->name} para el reporte {$report->code}.",
            $report,
            null,
            ['responsible_entity' => $entity->name]
        );

        return back()->with('success', "Gestión registrada ante {$entity->name} correctamente.");
    }

    public function storeComment(Request $request, Report $report): RedirectResponse
    {
        $this->authorize('comment', $report);

        $allowComments = (bool) Setting::getValue('allow_public_comments', '1');
        if (! $allowComments && $request->user()->isCitizen()) {
            abort(403, 'Los comentarios ciudadanos están deshabilitados temporalmente.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:1500'],
            'is_internal' => ['nullable', 'boolean'],
        ], [
            'body.required' => 'Escribe un comentario antes de enviarlo.',
            'body.min' => 'El comentario debe tener al menos 3 caracteres.',
        ]);

        $isInternal = ($request->user()->isAdmin() || $request->user()->isRepresentative())
            && $request->boolean('is_internal');

        $comment = ReportComment::create([
            'report_id' => $report->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_internal' => $isInternal,
        ]);

        if (! $isInternal && $report->user && $report->user_id !== $request->user()->id) {
            $report->user->notify(new ReportCommentAddedNotification($report, $comment->load('user')));
        }

        return back()->with('success', 'Comentario agregado correctamente.');
    }

    public function destroyImage(Report $report, ReportImage $image): RedirectResponse
    {
        $this->authorize('update', $report);

        if ($image->report_id !== $report->id) {
            abort(404);
        }

        Storage::disk('public')->delete($image->file_path);
        $image->delete();

        return back()->with('success', 'Fotografía eliminada del reporte.');
    }
}
