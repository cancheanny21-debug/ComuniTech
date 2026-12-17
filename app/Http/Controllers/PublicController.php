<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Report;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $totalReports = Report::count();
        $resolvedReports = Report::where('status', ReportStatus::RESUELTO->value)->count();
        $inProgressReports = Report::whereIn('status', [
            ReportStatus::EN_REVISION->value,
            ReportStatus::VALIDADO->value,
            ReportStatus::REMITIDO->value,
            ReportStatus::EN_PROCESO->value,
        ])->count();
        $registeredCitizens = User::whereHas('roles', fn ($q) => $q->where('name', 'ciudadano'))->count();
        $resolutionRate = $totalReports > 0 ? round(($resolvedReports / $totalReports) * 100, 1) : 0;

        $categories = Category::active()->withCount('reports')->get();
        $recentReports = Report::with(['category', 'sector', 'images'])
            ->publicVisible()
            ->latest('reported_at')
            ->take(6)
            ->get();

        $announcements = Announcement::with('sector')
            ->published()
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.home', compact(
            'totalReports',
            'resolvedReports',
            'inProgressReports',
            'registeredCitizens',
            'resolutionRate',
            'categories',
            'recentReports',
            'announcements'
        ));
    }

    public function reports(Request $request)
    {
        $query = Report::with(['category', 'sector', 'images', 'responsibleEntity'])
            ->publicVisible()
            ->latest('reported_at');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('sector')) {
            $query->where('sector_id', $request->integer('sector'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $reports = $query->paginate(9)->withQueryString();
        $categories = Category::active()->get();
        $sectors = Sector::active()->orderBy('name')->get();
        $statuses = ReportStatus::cases();

        return view('public.reports', compact('reports', 'categories', 'sectors', 'statuses'));
    }

    public function showReport(Report $report)
    {
        if (! $report->is_public && (! auth()->check() || ! auth()->user()->can('view', $report))) {
            abort(404);
        }

        $report->load(['category', 'sector', 'images', 'responsibleEntity', 'statusHistories.user', 'comments' => function ($q) {
            $q->where('is_internal', false)->with('user');
        }]);

        return view('public.report-show', compact('report'));
    }

    public function announcements(Request $request)
    {
        $query = Announcement::with(['sector', 'author'])
            ->published()
            ->orderByDesc('is_pinned')
            ->latest('published_at');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        $announcements = $query->paginate(9)->withQueryString();

        return view('public.announcements', compact('announcements'));
    }

    public function showAnnouncement(Announcement $announcement)
    {
        if (! $announcement->is_published && (! auth()->check() || ! auth()->user()->can('view', $announcement))) {
            abort(404);
        }

        $announcement->load(['sector', 'author']);

        return view('public.announcement-show', compact('announcement'));
    }

    public function map(Request $request)
    {
        $categories = Category::active()->get();
        $sectors = Sector::active()
            ->withCount('reports')
            ->orderByDesc('reports_count')
            ->get();

        $query = Report::with(['category', 'sector'])
            ->publicVisible()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        $mapReports = $query->get()->map(fn (Report $r) => [
            'id' => $r->id,
            'code' => $r->code,
            'title' => $r->title,
            'category' => $r->category->name,
            'color' => $r->category->color,
            'sector' => $r->sector->name,
            'status' => $r->status->label(),
            'lat' => (float) ($r->show_exact_location ? $r->latitude : round((float) $r->latitude, 3)),
            'lng' => (float) ($r->show_exact_location ? $r->longitude : round((float) $r->longitude, 3)),
            'url' => route('public.reports.show', $r),
        ]);

        return view('public.map', compact('categories', 'sectors', 'mapReports'));
    }
}
