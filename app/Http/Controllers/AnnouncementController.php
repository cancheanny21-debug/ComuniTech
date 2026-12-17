<?php

namespace App\Http\Controllers;

use App\Enums\AnnouncementType;
use App\Enums\UserRole;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Models\Announcement;
use App\Models\Sector;
use App\Models\User;
use App\Notifications\AnnouncementPublishedNotification;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::with(['author', 'sector'])
            ->orderByDesc('is_pinned')
            ->latest('created_at');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        $announcements = $query->paginate(10)->withQueryString();
        $types = AnnouncementType::cases();

        return view('avisos.index', compact('announcements', 'types'));
    }

    public function create()
    {
        $this->authorize('create', Announcement::class);

        $types = AnnouncementType::cases();
        $sectors = Sector::active()->orderBy('name')->get();

        return view('avisos.create', compact('types', 'sectors'));
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('announcements', 'public');
        }

        $isPublished = $request->boolean('is_published', true);

        $announcement = Announcement::create([
            'title' => $request->input('title'),
            'slug' => Str::slug($request->input('title')) . '-' . Str::random(5),
            'type' => $request->input('type'),
            'content' => $request->input('content'),
            'image_path' => $imagePath,
            'source' => $request->input('source') ?: 'Coordinación Comunitaria de Calderón',
            'author_id' => $request->user()->id,
            'sector_id' => $request->input('sector_id'),
            'is_published' => $isPublished,
            'is_pinned' => $request->boolean('is_pinned', false),
            'published_at' => $isPublished ? ($request->input('published_at') ?: now()) : null,
            'expires_at' => $request->input('expires_at'),
        ]);

        AuditService::log('announcement.created', "Publicación del aviso: {$announcement->title}.", $announcement);

        if ($isPublished) {
            $citizens = User::where('is_active', true)
                ->whereHas('roles', fn ($q) => $q->where('name', UserRole::CIUDADANO->value))
                ->get();

            if ($citizens->isNotEmpty()) {
                Notification::send($citizens, new AnnouncementPublishedNotification($announcement));
            }
        }

        return redirect()->route('announcements.index')
            ->with('success', 'Aviso comunitario guardado correctamente.');
    }

    public function edit(Announcement $announcement)
    {
        $this->authorize('update', $announcement);

        $types = AnnouncementType::cases();
        $sectors = Sector::active()->orderBy('name')->get();

        return view('avisos.edit', compact('announcement', 'types', 'sectors'));
    }

    public function update(StoreAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $this->authorize('update', $announcement);

        $imagePath = $announcement->image_path;
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('announcements', 'public');
        }

        $isPublished = $request->boolean('is_published', true);

        $announcement->update([
            'title' => $request->input('title'),
            'type' => $request->input('type'),
            'content' => $request->input('content'),
            'image_path' => $imagePath,
            'source' => $request->input('source') ?: 'Coordinación Comunitaria de Calderón',
            'sector_id' => $request->input('sector_id'),
            'is_published' => $isPublished,
            'is_pinned' => $request->boolean('is_pinned', false),
            'published_at' => $isPublished ? ($request->input('published_at') ?: $announcement->published_at ?? now()) : null,
            'expires_at' => $request->input('expires_at'),
        ]);

        AuditService::log('announcement.updated', "Actualización del aviso: {$announcement->title}.", $announcement);

        return redirect()->route('announcements.index')
            ->with('success', 'Aviso comunitario actualizado.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->authorize('delete', $announcement);

        $title = $announcement->title;
        $announcement->delete();

        AuditService::log('announcement.deleted', "Eliminación del aviso: {$title}.", $announcement);

        return redirect()->route('announcements.index')
            ->with('success', 'Aviso comunitario eliminado.');
    }
}
