@extends('layouts.public')

@section('title', 'ComuniTech — Tecnología para ayudar a la comunidad | Calderón, Ecuador')

@section('content')
<!-- Banner Principal -->
<section id="inicio" class="relative overflow-hidden bg-gradient-to-br from-[#0F172A] via-[#172554] to-[#1E3A8A] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-[#DBEAFE]">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#16A34A]"></i>
                    Comunidad de Calderón · Quito, Ecuador
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Tecnología para <span class="text-[#60A5FA]">ayudar a la comunidad</span> de Calderón
                </h1>
                <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                    ComuniTech conecta a los habitantes de Calderón con sus representantes comunitarios y entidades responsables para registrar, dar seguimiento transparente y resolver problemas de servicios básicos.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ auth()->check() ? route('reports.create') : route('login') }}"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#2563EB] hover:bg-blue-500 text-white font-bold text-sm shadow-lg shadow-blue-600/30 transition-all">
                        <i data-lucide="megaphone" class="w-5 h-5"></i>
                        Reportar un problema
                    </a>
                    <a href="{{ route('public.reports') }}"
                        class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold text-sm transition-all">
                        <i data-lucide="search" class="w-4 h-4"></i>
                        Ver reportes públicos
                    </a>
                </div>
            </div>

            <!-- Ilustración vectorial comunitaria -->
            <div class="lg:col-span-5">
                <div class="relative rounded-3xl bg-white/5 border border-white/10 p-6 backdrop-blur-sm shadow-2xl">
                    <svg viewBox="0 0 420 300" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                        <rect x="16" y="20" width="388" height="260" rx="20" fill="#0F172A" stroke="#334155" stroke-width="1.5"/>
                        <!-- Barra superior -->
                        <circle cx="42" cy="44" r="5" fill="#EF4444"/>
                        <circle cx="60" cy="44" r="5" fill="#F59E0B"/>
                        <circle cx="78" cy="44" r="5" fill="#16A34A"/>
                        <rect x="108" y="38" width="170" height="12" rx="6" fill="#1E293B"/>
                        <!-- Tarjeta mapa -->
                        <rect x="34" y="72" width="210" height="135" rx="14" fill="#1E293B" stroke="#334155"/>
                        <path d="M52 140C90 105 140 165 182 120C205 95 225 110 230 130" stroke="#2563EB" stroke-width="3" stroke-linecap="round" stroke-dasharray="6 4"/>
                        <circle cx="95" cy="124" r="9" fill="#2563EB"/>
                        <circle cx="95" cy="124" r="4" fill="#FFFFFF"/>
                        <circle cx="172" cy="128" r="9" fill="#16A34A"/>
                        <circle cx="172" cy="128" r="4" fill="#FFFFFF"/>
                        <circle cx="135" cy="162" r="8" fill="#F59E0B"/>
                        <circle cx="135" cy="162" r="3.5" fill="#FFFFFF"/>
                        <!-- Tarjetas métricas -->
                        <rect x="258" y="72" width="128" height="60" rx="12" fill="#1E3A8A"/>
                        <rect x="272" y="88" width="52" height="8" rx="4" fill="#93C5FD"/>
                        <rect x="272" y="106" width="84" height="12" rx="6" fill="#FFFFFF"/>
                        <rect x="258" y="146" width="128" height="61" rx="12" fill="#14532D"/>
                        <rect x="272" y="162" width="60" height="8" rx="4" fill="#86EFAC"/>
                        <rect x="272" y="180" width="76" height="12" rx="6" fill="#FFFFFF"/>
                        <!-- Barra inferior -->
                        <rect x="34" y="222" width="352" height="40" rx="10" fill="#1E293B"/>
                        <circle cx="56" cy="242" r="8" fill="#16A34A"/>
                        <rect x="74" y="237" width="140" height="10" rx="5" fill="#CBD5E1"/>
                        <rect x="296" y="232" width="74" height="20" rx="8" fill="#2563EB"/>
                    </svg>
                    <div class="mt-4 flex items-center justify-between text-xs text-slate-300">
                        <span>Trazabilidad transparente</span>
                        <span class="inline-flex items-center gap-1 text-[#86EFAC] font-semibold">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            Datos reales de Calderón
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Estadísticas Generales -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-md border border-slate-200 dark:border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Reportes registrados</span>
                <div class="p-2 rounded-lg bg-[#DBEAFE] text-[#2563EB]"><i data-lucide="clipboard-list" class="w-4 h-4"></i></div>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-[#0F172A] dark:text-white">{{ $totalReports }}</p>
            <p class="mt-1 text-xs text-slate-500">Total histórico en la comunidad</p>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-md border border-slate-200 dark:border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">En gestión</span>
                <div class="p-2 rounded-lg bg-amber-100 text-amber-700"><i data-lucide="clock" class="w-4 h-4"></i></div>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-[#0F172A] dark:text-white">{{ $inProgressReports }}</p>
            <p class="mt-1 text-xs text-slate-500">Validados, remitidos o en proceso</p>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-md border border-slate-200 dark:border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Problemas resueltos</span>
                <div class="p-2 rounded-lg bg-green-100 text-[#16A34A]"><i data-lucide="check-circle-2" class="w-4 h-4"></i></div>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-[#16A34A]">{{ $resolvedReports }}</p>
            <p class="mt-1 text-xs text-slate-500">Tasa de resolución: {{ $resolutionRate }}%</p>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-md border border-slate-200 dark:border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ciudadanos activos</span>
                <div class="p-2 rounded-lg bg-indigo-100 text-indigo-700"><i data-lucide="users" class="w-4 h-4"></i></div>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-[#0F172A] dark:text-white">{{ $registeredCitizens }}</p>
            <p class="mt-1 text-xs text-slate-500">Vecinos participando en Calderón</p>
        </div>
    </div>
</section>

<!-- Nosotros -->
<section id="nosotros" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div class="space-y-4">
            <span class="text-xs font-bold uppercase tracking-widest text-[#2563EB]">Sobre ComuniTech</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] dark:text-white">
                Un puente digital entre la ciudadanía de Calderón y sus representantes
            </h2>
            <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                En sectores como Carapungo, Calderón Centro, Zabala, Marianitas, Llano Grande o San Juan, los problemas en servicios básicos requieren canales organizados de comunicación y seguimiento. ComuniTech centraliza los reportes ciudadanos con evidencia fotográfica, geolocalización y trazabilidad completa.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                    <i data-lucide="eye" class="w-5 h-5 text-[#2563EB] mb-2"></i>
                    <h3 class="font-bold text-sm">Transparencia total</h3>
                    <p class="text-xs text-slate-500 mt-1">Cada cambio de estado queda registrado con fecha, responsable y observaciones.</p>
                </div>
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                    <i data-lucide="lock" class="w-5 h-5 text-[#16A34A] mb-2"></i>
                    <h3 class="font-bold text-sm">Privacidad protegida</h3>
                    <p class="text-xs text-slate-500 mt-1">Los datos personales y direcciones exactas de los vecinos se resguardan en vistas públicas.</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 border border-slate-200 dark:border-slate-800 shadow-sm space-y-5">
            <h3 class="text-lg font-bold text-[#0F172A] dark:text-white">¿Cómo funciona el sistema?</h3>
            <div class="space-y-4">
                @foreach([
                    ['num' => '01', 'title' => 'Registra el problema', 'desc' => 'Selecciona la categoría, sector, ubicación en el mapa y adjunta fotografías como evidencia.'],
                    ['num' => '02', 'title' => 'Validación comunitaria', 'desc' => 'Un representante comunitario revisa, clasifica y prioriza el caso.'],
                    ['num' => '03', 'title' => 'Gestión ante entidades', 'desc' => 'Se asigna y registra la gestión ante la entidad responsable correspondiente.'],
                    ['num' => '04', 'title' => 'Seguimiento hasta la solución', 'desc' => 'Recibes notificaciones en cada avance hasta confirmar la resolución.'],
                ] as $step)
                    <div class="flex items-start gap-4">
                        <span class="w-9 h-9 rounded-xl bg-[#DBEAFE] text-[#2563EB] font-extrabold text-sm flex items-center justify-center shrink-0">
                            {{ $step['num'] }}
                        </span>
                        <div>
                            <h4 class="font-bold text-sm text-[#0F172A] dark:text-white">{{ $step['title'] }}</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Beneficios de la plataforma -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="bg-[#0F172A] text-white rounded-3xl p-8 sm:p-10 border border-slate-800">
        <div class="max-w-2xl mb-8">
            <span class="text-xs font-bold uppercase tracking-widest text-[#60A5FA]">Beneficios para Calderón</span>
            <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold">¿Por qué usar ComuniTech?</h2>
            <p class="mt-2 text-sm text-slate-300">Tecnología al servicio de la organización barrial, la transparencia y la mejora continua de los servicios básicos.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['icon' => 'clock', 'title' => 'Seguimiento en tiempo real', 'desc' => 'Consulta cada cambio de estado desde el registro inicial hasta la confirmación de solución.'],
                ['icon' => 'map-pin', 'title' => 'Geolocalización precisa', 'desc' => 'Visualiza los puntos críticos por sector en el mapa comunitario de Calderón.'],
                ['icon' => 'file-bar-chart', 'title' => 'Datos e informes reales', 'desc' => 'Estadísticas dinámicas e informes descargables en PDF y Excel para gestión barrial.'],
                ['icon' => 'bell-ring', 'title' => 'Comunicación directa', 'desc' => 'Notificaciones oportunas sobre avances, resoluciones y avisos comunitarios oficiales.'],
            ] as $benefit)
                <div class="p-5 rounded-2xl bg-white/5 border border-white/10 space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-[#2563EB]/20 text-[#60A5FA] flex items-center justify-center">
                        <i data-lucide="{{ $benefit['icon'] }}" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-sm text-white">{{ $benefit['title'] }}</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">{{ $benefit['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Servicios comunitarios / Categorías -->
<section id="servicios" class="bg-white dark:bg-slate-900/60 border-y border-slate-200 dark:border-slate-800 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-[#2563EB]">Áreas de atención</span>
            <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-[#0F172A] dark:text-white">Servicios comunitarios cubiertos</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Categorías administrables para canalizar cada necesidad de la parroquia Calderón.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($categories as $category)
                <a href="{{ route('public.reports', ['category' => $category->id]) }}"
                    class="group p-6 rounded-2xl bg-[#F8FAFC] dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-[#2563EB] transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white shadow-sm" style="background-color: {{ $category->color }}">
                            <i data-lucide="{{ $category->icon }}" class="w-5 h-5"></i>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-200/70 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                            {{ $category->reports_count }} reportes
                        </span>
                    </div>
                    <h3 class="font-bold text-base text-[#0F172A] dark:text-white group-hover:text-[#2563EB] transition-colors">{{ $category->name }}</h3>
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ $category->description }}</p>
                    @if($category->has_emergency_notice)
                        <p class="mt-3 text-[11px] font-semibold text-red-600 dark:text-red-400 flex items-center gap-1">
                            <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                            No sustituye al ECU 911 en emergencias.
                        </p>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Reportes recientes -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-[#2563EB]">Seguimiento ciudadano</span>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#0F172A] dark:text-white">Reportes recientes</h2>
        </div>
        <a href="{{ route('public.reports') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#2563EB] hover:underline">
            Ver todos los reportes
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

    @if($recentReports->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center text-sm text-slate-500">
            Aún no hay reportes públicos registrados.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($recentReports as $report)
                <article class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-xs font-mono font-bold text-[#2563EB] bg-[#DBEAFE] dark:bg-blue-950/60 px-2.5 py-1 rounded-lg">
                                {{ $report->code }}
                            </span>
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full border {{ $report->status->badgeClasses() }}">
                                {{ $report->status->shortLabel() }}
                            </span>
                        </div>
                        <h3 class="font-bold text-base text-[#0F172A] dark:text-white line-clamp-2">{{ $report->title }}</h3>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $report->description }}</p>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#2563EB]"></i>
                            {{ $report->sector->name }}
                        </span>
                        <a href="{{ route('public.reports.show', $report) }}" class="font-semibold text-[#2563EB] hover:underline">
                            Ver detalle
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<!-- Avisos comunitarios -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-[#16A34A]">Información oficial local</span>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#0F172A] dark:text-white">Avisos comunitarios</h2>
        </div>
        <a href="{{ route('announcements.public') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#2563EB] hover:underline">
            Ver todos los avisos
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @forelse($announcements as $announcement)
            <article class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 flex flex-col justify-between">
                <div>
                    <span class="inline-block text-[11px] font-semibold px-2.5 py-1 rounded-full {{ $announcement->type->badgeClasses() }}">
                        {{ $announcement->type->label() }}
                    </span>
                    <h3 class="mt-3 font-bold text-base text-[#0F172A] dark:text-white">{{ $announcement->title }}</h3>
                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 line-clamp-3">{{ $announcement->content }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                    <span>{{ $announcement->published_at?->format('d/m/Y') }}</span>
                    <a href="{{ route('announcements.public.show', $announcement) }}" class="font-semibold text-[#2563EB] hover:underline">Leer aviso</a>
                </div>
            </article>
        @empty
            <div class="md:col-span-3 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-8 text-center text-sm text-slate-500">
                No hay avisos comunitarios publicados actualmente.
            </div>
        @endforelse
    </div>
</section>
@endsection
