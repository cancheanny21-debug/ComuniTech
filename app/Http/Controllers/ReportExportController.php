<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\Report;
use App\Models\Sector;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;

class ReportExportController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::active()->get();
        $sectors = Sector::active()->orderBy('name')->get();
        $statuses = ReportStatus::cases();

        $reports = $this->filteredQuery($request)->paginate(15)->withQueryString();

        return view('informes.index', compact('categories', 'sectors', 'statuses', 'reports'));
    }

    public function exportPdf(Request $request)
    {
        $reports = $this->filteredQuery($request)->get();
        $summary = $this->buildSummary($reports);
        $generatedBy = $request->user()->name;
        $generatedAt = now();

        AuditService::log('export.pdf', 'Generación de informe comunitario en formato PDF.', null, null, [
            'total_records' => $reports->count(),
        ]);

        $pdf = Pdf::loadView('informes.pdf', compact('reports', 'summary', 'generatedBy', 'generatedAt'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('ComuniTech_Informe_Comunitario_' . now()->format('Ymd_His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $reports = $this->filteredQuery($request)->get();

        AuditService::log('export.excel', 'Generación de informe comunitario en formato Excel (.xlsx).', null, null, [
            'total_records' => $reports->count(),
        ]);

        $fileName = 'ComuniTech_Informe_Comunitario_' . now()->format('Ymd_His') . '.xlsx';
        $tempPath = storage_path('app/' . $fileName);

        $writer = new Writer();
        $writer->openToFile($tempPath);

        $headerStyle = new Style(fontBold: true);

        $writer->addRow(Row::fromValuesWithStyles(['ComuniTech - Informe de Reportes Comunitarios (Calderón, Ecuador)'], [0 => $headerStyle]));
        $writer->addRow(Row::fromValues(['Generado por:', $request->user()->name, 'Fecha:', now()->format('d/m/Y H:i')]));
        $writer->addRow(Row::fromValues([]));

        $writer->addRow(Row::fromValuesWithStyles([
            'Código',
            'Título',
            'Categoría',
            'Sector',
            'Ciudadano',
            'Prioridad',
            'Estado',
            'Entidad Responsable',
            'Fecha Registro',
            'Observaciones',
        ], array_fill(0, 10, $headerStyle)));

        foreach ($reports as $report) {
            $writer->addRow(Row::fromValues([
                $report->code,
                $report->title,
                $report->category?->name ?? '-',
                $report->sector?->name ?? '-',
                $report->user?->name ?? '-',
                $report->priority->label(),
                $report->status->label(),
                $report->responsibleEntity?->name ?? 'Sin asignar',
                $report->reported_at?->format('d/m/Y H:i') ?? '-',
                $report->observations ?? '-',
            ]));
        }

        $writer->close();

        return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
    }

    protected function filteredQuery(Request $request)
    {
        $query = Report::with(['category', 'sector', 'user', 'responsibleEntity'])
            ->latest('reported_at');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('sector_id')) {
            $query->where('sector_id', $request->integer('sector_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('reported_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('reported_at', '<=', $request->date('date_to'));
        }

        return $query;
    }

    protected function buildSummary($reports): array
    {
        $total = $reports->count();
        $resolved = $reports->where('status', ReportStatus::RESUELTO)->count();
        $pending = $reports->where('status', ReportStatus::PENDIENTE)->count();

        return [
            'total' => $total,
            'resolved' => $resolved,
            'pending' => $pending,
            'resolution_rate' => $total > 0 ? round(($resolved / $total) * 100, 1) : 0,
        ];
    }
}
