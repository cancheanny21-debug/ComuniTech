@extends('layouts.public')

@section('title', 'Mapa comunitario de Calderón — ComuniTech')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] dark:text-white">Mapa comunitario de Calderón</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Visualización geográfica aproximada de reportes públicos (protegiendo ubicaciones privadas).</p>
        </div>

        <form method="GET" action="{{ route('public.map') }}" class="flex items-center gap-2">
            <select name="category" onchange="this.form.submit()" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm">
                <option value="">Todas las categorías</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-3">
            <div id="public-calderon-map" class="w-full h-[460px] rounded-xl"></div>
        </div>

        <div class="lg:col-span-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
            <h2 class="text-base font-bold text-[#0F172A] dark:text-white">Sectores con más reportes</h2>
            <div class="space-y-3">
                @foreach($sectors->take(8) as $sector)
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-700 dark:text-slate-300">{{ $sector->name }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#DBEAFE] text-[#2563EB]">
                            {{ $sector->reports_count }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const map = L.map('public-calderon-map').setView([-0.0985, -78.4231], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const reports = @json($mapReports);

    reports.forEach((item) => {
        const marker = L.circleMarker([item.lat, item.lng], {
            radius: 9,
            fillColor: item.color || '#2563EB',
            color: '#ffffff',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.9
        }).addTo(map);

        marker.bindPopup(`
            <div style="min-width:190px">
                <p style="font-weight:700;margin:0 0 4px 0;color:#0F172A">${item.code} · ${item.category}</p>
                <p style="font-size:12px;margin:0 0 6px 0">${item.title}</p>
                <p style="font-size:11px;color:#475569;margin:0 0 6px 0">${item.sector} · ${item.status}</p>
                <a href="${item.url}" style="font-size:12px;font-weight:600;color:#2563EB">Ver seguimiento →</a>
            </div>
        `);
    });
});
</script>
@endpush
