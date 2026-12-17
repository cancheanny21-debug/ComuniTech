<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Report;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('roles', 'sector');

        if ($user->isAdmin()) {
            return $this->adminDashboard($user);
        }

        if ($user->isRepresentative()) {
            return $this->representativeDashboard($user);
        }

        return $this->citizenDashboard($user);
    }

    protected function citizenDashboard(User $user)
    {
        $myReportsQuery = Report::where('user_id', $user->id);

        $stats = [
            'total' => (clone $myReportsQuery)->count(),
            'pendientes' => (clone $myReportsQuery)->where('status', ReportStatus::PENDIENTE->value)->count(),
            'en_proceso' => (clone $myReportsQuery)->whereIn('status', [
                ReportStatus::EN_REVISION->value,
                ReportStatus::VALIDADO->value,
                ReportStatus::REMITIDO->value,
                ReportStatus::EN_PROCESO->value,
            ])->count(),
            'resueltos' => (clone $myReportsQuery)->where('status', ReportStatus::RESUELTO->value)->count(),
        ];

        $recentReports = Report::with(['category', 'sector', 'responsibleEntity'])
            ->where('user_id', $user->id)
            ->latest('reported_at')
            ->take(6)
            ->get();

        $announcements = Announcement::with('sector')
            ->published()
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('ciudadano.dashboard', compact('user', 'stats', 'recentReports', 'announcements'));
    }

    protected function representativeDashboard(User $user)
    {
        $data = $this->sharedManagementMetrics();
        $data['user'] = $user;

        return view('representante.dashboard', $data);
    }

    protected function adminDashboard(User $user)
    {
        $data = $this->sharedManagementMetrics();
        $data['user'] = $user;

        return view('admin.dashboard', $data);
    }

    protected function sharedManagementMetrics(): array
    {
        $totalReports = Report::count();
        $pendingReports = Report::where('status', ReportStatus::PENDIENTE->value)->count();
        $reviewReports = Report::where('status', ReportStatus::EN_REVISION->value)->count();
        $inProcessReports = Report::whereIn('status', [
            ReportStatus::VALIDADO->value,
            ReportStatus::REMITIDO->value,
            ReportStatus::EN_PROCESO->value,
        ])->count();
        $resolvedReports = Report::where('status', ReportStatus::RESUELTO->value)->count();

        $totalCitizens = User::whereHas('roles', fn ($q) => $q->where('name', 'ciudadano'))->count();
        $resolutionRate = $totalReports > 0 ? round(($resolvedReports / $totalReports) * 100, 1) : 0;

        $topCategory = Category::withCount('reports')
            ->orderByDesc('reports_count')
            ->first();

        $recentReports = Report::with(['category', 'sector', 'user', 'responsibleEntity'])
            ->latest('reported_at')
            ->take(8)
            ->get();

        // Gráfico de barras por categoría
        $categoryChart = Category::withCount('reports')
            ->orderByDesc('reports_count')
            ->get()
            ->map(fn ($c) => [
                'name' => $c->name,
                'count' => $c->reports_count,
                'color' => $c->color,
            ]);

        // Gráfico circular por estado
        $statusCounts = Report::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusChart = collect(ReportStatus::cases())->map(fn (ReportStatus $status) => [
            'label' => $status->shortLabel(),
            'count' => (int) ($statusCounts[$status->value] ?? 0),
            'color' => $status->hexColor(),
        ]);

        // Gráfico de líneas por mes (últimos 6 meses)
        $monthlyRaw = Report::select(
            DB::raw("DATE_FORMAT(reported_at, '%Y-%m') as month_key"),
            DB::raw('count(*) as total')
        )
            ->where('reported_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->pluck('total', 'month_key');

        $monthlyChart = collect(range(5, 0))->map(function ($monthsAgo) use ($monthlyRaw) {
            $date = now()->subMonths($monthsAgo);
            $key = $date->format('Y-m');

            return [
                'label' => ucfirst($date->translatedFormat('M Y')),
                'count' => (int) ($monthlyRaw[$key] ?? 0),
            ];
        });

        // Sectores con más reportes
        $topSectors = Sector::withCount('reports')
            ->orderByDesc('reports_count')
            ->take(5)
            ->get();

        // Marcadores para el mapa
        $mapReports = Report::with(['category', 'sector'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->latest('reported_at')
            ->take(100)
            ->get()
            ->map(fn (Report $r) => [
                'id' => $r->id,
                'code' => $r->code,
                'title' => $r->title,
                'category' => $r->category->name,
                'color' => $r->category->color,
                'sector' => $r->sector->name,
                'status' => $r->status->shortLabel(),
                'lat' => (float) $r->latitude,
                'lng' => (float) $r->longitude,
                'url' => route('reports.show', $r),
            ]);

        return compact(
            'totalReports',
            'pendingReports',
            'reviewReports',
            'inProcessReports',
            'resolvedReports',
            'totalCitizens',
            'resolutionRate',
            'topCategory',
            'recentReports',
            'categoryChart',
            'statusChart',
            'monthlyChart',
            'topSectors',
            'mapReports'
        );
    }
}
