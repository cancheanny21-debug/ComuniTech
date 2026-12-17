<!-- Tarjetas KPI -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">Total de reportes</span>
            <div class="p-2 rounded-lg bg-[#DBEAFE] text-[#2563EB]"><i data-lucide="clipboard-list" class="w-4 h-4"></i></div>
        </div>
        <p class="mt-2 text-3xl font-extrabold">{{ $totalReports }}</p>
        <p class="mt-1 text-xs text-slate-500">Pendientes: <strong>{{ $pendingReports }}</strong> · En revisión: <strong>{{ $reviewReports }}</strong></p>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">En proceso / gestión</span>
            <div class="p-2 rounded-lg bg-amber-100 text-amber-700"><i data-lucide="loader" class="w-4 h-4"></i></div>
        </div>
        <p class="mt-2 text-3xl font-extrabold">{{ $inProcessReports }}</p>
        <p class="mt-1 text-xs text-slate-500">Validados, remitidos o en ejecución</p>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">Resueltos</span>
            <div class="p-2 rounded-lg bg-green-100 text-[#16A34A]"><i data-lucide="check-circle-2" class="w-4 h-4"></i></div>
        </div>
        <p class="mt-2 text-3xl font-extrabold text-[#16A34A]">{{ $resolvedReports }}</p>
        <p class="mt-1 text-xs text-slate-500">Porcentaje de resolución: <strong>{{ $resolutionRate }}%</strong></p>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">Ciudadanos registrados</span>
            <div class="p-2 rounded-lg bg-indigo-100 text-indigo-700"><i data-lucide="users" class="w-4 h-4"></i></div>
        </div>
        <p class="mt-2 text-3xl font-extrabold">{{ $totalCitizens }}</p>
        <p class="mt-1 text-xs text-slate-500">
            Top categoría: <strong>{{ $topCategory?->name ?? 'N/A' }}</strong>
        </p>
    </div>
</div>

<!-- Gráficos estadísticos Chart.js -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <h2 class="text-sm font-bold mb-4">Reportes por categoría</h2>
        <div class="h-64"><canvas id="chartByCategory"></canvas></div>
    </div>

    <div class="lg:col-span-3 bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <h2 class="text-sm font-bold mb-4">Por estado</h2>
        <div class="h-64"><canvas id="chartByStatus"></canvas></div>
    </div>

    <div class="lg:col-span-4 bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <h2 class="text-sm font-bold mb-4">Tendencia mensual</h2>
        <div class="h-64"><canvas id="chartByMonth"></canvas></div>
    </div>
</div>

<!-- Mapa + Sectores -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl p-4 border border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold">Mapa de problemas comunitarios en Calderón</h2>
            <a href="{{ route('exports.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">Exportar informes →</a>
        </div>
        <div id="admin-calderon-map" class="w-full h-80 rounded-xl"></div>
    </div>

    <div class="lg:col-span-4 bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800 space-y-4">
        <h2 class="text-sm font-bold">Sectores con mayor incidencia</h2>
        <div class="space-y-3">
            @forelse($topSectors as $sector)
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="font-semibold">{{ $sector->name }}</span>
                        <span class="text-slate-500">{{ $sector->reports_count }} reportes</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                        @php $pct = $totalReports > 0 ? min(100, round(($sector->reports_count / $totalReports) * 100)) : 0; @endphp
                        <div class="h-full bg-[#2563EB] rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-500">Sin datos de sectores.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Tabla de reportes recientes -->
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h2 class="text-sm font-bold">Reportes recientes</h2>
        <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">Gestionar todos</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3">Código</th>
                    <th class="px-5 py-3">Problema</th>
                    <th class="px-5 py-3">Categoría</th>
                    <th class="px-5 py-3">Sector</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3 text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($recentReports as $report)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30">
                        <td class="px-5 py-3 font-mono font-bold text-[#2563EB]">{{ $report->code }}</td>
                        <td class="px-5 py-3 font-medium max-w-xs truncate">{{ $report->title }}</td>
                        <td class="px-5 py-3">{{ $report->category?->name }}</td>
                        <td class="px-5 py-3">{{ $report->sector?->name }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $report->status->badgeClasses() }}">
                                {{ $report->status->shortLabel() }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('reports.show', $report) }}" class="font-semibold text-[#2563EB] hover:underline">Gestionar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No hay reportes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const catData = @json($categoryChart);
    const statusData = @json($statusChart);
    const monthData = @json($monthlyChart);
    const mapReports = @json($mapReports);

    new Chart(document.getElementById('chartByCategory'), {
        type: 'bar',
        data: {
            labels: catData.map(i => i.name),
            datasets: [{
                label: 'Reportes',
                data: catData.map(i => i.count),
                backgroundColor: catData.map(i => i.color),
                borderRadius: 6,
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('chartByStatus'), {
        type: 'doughnut',
        data: {
            labels: statusData.map(i => i.label),
            datasets: [{
                data: statusData.map(i => i.count),
                backgroundColor: statusData.map(i => i.color),
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } } }
    });

    new Chart(document.getElementById('chartByMonth'), {
        type: 'line',
        data: {
            labels: monthData.map(i => i.label),
            datasets: [{
                label: 'Reportes',
                data: monthData.map(i => i.count),
                borderColor: '#2563EB',
                backgroundColor: 'rgba(37, 99, 235, 0.15)',
                fill: true,
                tension: 0.35
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    const map = L.map('admin-calderon-map').setView([-0.0985, -78.4231], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    mapReports.forEach((item) => {
        L.circleMarker([item.lat, item.lng], {
            radius: 8,
            fillColor: item.color || '#2563EB',
            color: '#ffffff',
            weight: 2,
            fillOpacity: 0.9
        }).addTo(map).bindPopup(`<strong>${item.code}</strong><br>${item.title}<br><a href="${item.url}">Abrir →</a>`);
    });
});
</script>
@endpush
