<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Informe Comunitario ComuniTech</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0F172A; margin: 20px; }
        .header { border-bottom: 2px solid #2563EB; padding-bottom: 12px; margin-bottom: 16px; display: table; width: 100%; }
        .header-left { display: table-cell; vertical-align: middle; }
        .header-right { display: table-cell; text-align: right; vertical-align: middle; font-size: 10px; color: #475569; }
        .brand { font-size: 20px; font-weight: bold; color: #0F172A; }
        .brand span { color: #2563EB; }
        .slogan { font-size: 10px; color: #64748B; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary td { border: 1px solid #CBD5E1; padding: 8px 10px; background: #F8FAFC; text-align: center; }
        .summary .val { font-size: 16px; font-weight: bold; color: #2563EB; display: block; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #0F172A; color: #FFFFFF; padding: 7px 6px; text-align: left; font-size: 10px; }
        table.data td { border-bottom: 1px solid #E2E8F0; padding: 6px; font-size: 10px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #F8FAFC; }
        .footer { margin-top: 20px; font-size: 9px; color: #64748B; text-align: center; border-top: 1px solid #E2E8F0; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="brand">Comuni<span>Tech</span></div>
            <div class="slogan">Tecnología para ayudar a la comunidad · Calderón, Ecuador</div>
        </div>
        <div class="header-right">
            <strong>Informe de Gestión Comunitaria</strong><br>
            Generado por: {{ $generatedBy }}<br>
            Fecha: {{ $generatedAt->format('d/m/Y H:i') }}
        </div>
    </div>

    <table class="summary">
        <tr>
            <td><span class="val">{{ $summary['total'] }}</span>Total de reportes</td>
            <td><span class="val">{{ $summary['pending'] }}</span>Pendientes</td>
            <td><span class="val" style="color:#16A34A;">{{ $summary['resolved'] }}</span>Resueltos</td>
            <td><span class="val" style="color:#16A34A;">{{ $summary['resolution_rate'] }}%</span>Porcentaje de resolución</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Código</th>
                <th>Título del problema</th>
                <th>Categoría</th>
                <th>Sector</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>Entidad responsable</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
                <tr>
                    <td><strong>{{ $report->code }}</strong></td>
                    <td>{{ $report->title }}</td>
                    <td>{{ $report->category?->name }}</td>
                    <td>{{ $report->sector?->name }}</td>
                    <td>{{ $report->priority->label() }}</td>
                    <td>{{ $report->status->shortLabel() }}</td>
                    <td>{{ $report->responsibleEntity?->name ?? 'Sin asignar' }}</td>
                    <td>{{ $report->reported_at?->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding: 16px;">No existen reportes para los filtros seleccionados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Documento generado automáticamente por la plataforma ComuniTech — Calderón, Quito, Ecuador.
    </div>
</body>
</html>
