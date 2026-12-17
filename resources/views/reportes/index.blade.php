@extends('layouts.app')

@section('page_title', auth()->user()->isCitizen() ? 'Mis reportes' : 'Gestión de reportes comunitarios')

@section('content')
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4">
    <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Código, título o referencia..."
            class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">

        <select name="category_id" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <option value="">Categoría: Todas</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <select name="sector_id" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <option value="">Sector: Todos</option>
            @foreach($sectors as $sector)
                <option value="{{ $sector->id }}" @selected(request('sector_id') == $sector->id)>{{ $sector->name }}</option>
            @endforeach
        </select>

        <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <option value="">Estado: Todos</option>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') == $status->value)>{{ $status->shortLabel() }}</option>
            @endforeach
        </select>

        <select name="priority" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <option value="">Prioridad: Todas</option>
            @foreach($priorities as $priority)
                <option value="{{ $priority->value }}" @selected(request('priority') == $priority->value)>{{ $priority->label() }}</option>
            @endforeach
        </select>

        <input type="date" name="date_from" value="{{ request('date_from') }}" title="Desde"
            class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">

        <input type="date" name="date_to" value="{{ request('date_to') }}" title="Hasta"
            class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">

        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-semibold">Filtrar</button>
            <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">Limpiar</a>
        </div>
    </form>
</div>

<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3">Código</th>
                    <th class="px-5 py-3">Problema</th>
                    <th class="px-5 py-3">Categoría</th>
                    <th class="px-5 py-3">Sector</th>
                    <th class="px-5 py-3">Prioridad</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3">Fecha</th>
                    <th class="px-5 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($reports as $report)
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30">
                        <td class="px-5 py-3 font-mono font-bold text-[#2563EB] whitespace-nowrap">{{ $report->code }}</td>
                        <td class="px-5 py-3 font-semibold max-w-xs truncate">{{ $report->title }}</td>
                        <td class="px-5 py-3 whitespace-nowrap">{{ $report->category?->name }}</td>
                        <td class="px-5 py-3 whitespace-nowrap">{{ $report->sector?->name }}</td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full border text-[11px] font-semibold {{ $report->priority->badgeClasses() }}">
                                {{ $report->priority->label() }}
                            </span>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full border text-[11px] font-semibold {{ $report->status->badgeClasses() }}">
                                {{ $report->status->shortLabel() }}
                            </span>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap text-slate-500">{{ $report->reported_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('reports.show', $report) }}" class="font-semibold text-[#2563EB] hover:underline">Ver</a>
                            @can('update', $report)
                                <a href="{{ route('reports.edit', $report) }}" class="font-semibold text-slate-600 dark:text-slate-300 hover:underline">Editar</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                            <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-400"></i>
                            <p class="font-semibold">No se encontraron reportes</p>
                            <p class="text-[11px] mt-1">Registra un nuevo reporte o ajusta los filtros de búsqueda.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reports->hasPages())
        <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
