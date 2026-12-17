@extends('layouts.public')

@section('title', 'Reportes públicos — ComuniTech')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] dark:text-white">Reportes comunitarios públicos</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Consulta el estado y seguimiento de los problemas reportados en Calderón (datos personales protegidos).</p>
        </div>
        <a href="{{ auth()->check() ? route('reports.create') : route('login') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition-colors shrink-0">
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            Reportar un problema
        </a>
    </div>

    <!-- Filtros -->
    <form method="GET" action="{{ route('public.reports') }}" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Código o palabra clave..."
            class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">

        <select name="category" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            <option value="">Todas las categorías</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <select name="sector" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            <option value="">Todos los sectores</option>
            @foreach($sectors as $sector)
                <option value="{{ $sector->id }}" @selected(request('sector') == $sector->id)>{{ $sector->name }}</option>
            @endforeach
        </select>

        <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            <option value="">Todos los estados</option>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') == $status->value)>{{ $status->shortLabel() }}</option>
            @endforeach
        </select>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-sm font-semibold">Filtrar</button>
            <a href="{{ route('public.reports') }}" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">Limpiar</a>
        </div>
    </form>

    @if($reports->isEmpty())
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center">
            <i data-lucide="search-x" class="w-10 h-10 text-slate-400 mx-auto mb-3"></i>
            <h2 class="font-bold text-base">No se encontraron reportes con esos filtros</h2>
            <p class="text-xs text-slate-500 mt-1">Prueba cambiando los criterios de búsqueda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($reports as $report)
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
                        <div class="flex items-center gap-2 text-xs font-semibold mb-2" style="color: {{ $report->category->color }}">
                            <i data-lucide="{{ $report->category->icon }}" class="w-3.5 h-3.5"></i>
                            <span>{{ $report->category->name }}</span>
                        </div>
                        <h2 class="font-bold text-base text-[#0F172A] dark:text-white line-clamp-2">{{ $report->title }}</h2>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 line-clamp-3">{{ $report->description }}</p>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-[#2563EB]"></i>
                            {{ $report->sector->name }}
                        </span>
                        <a href="{{ route('public.reports.show', $report) }}" class="font-semibold text-[#2563EB] hover:underline">
                            Ver seguimiento
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
