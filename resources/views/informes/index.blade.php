@extends('layouts.app')

@section('page_title', 'Generación de informes PDF y Excel')

@section('content')
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-bold">Filtros del informe comunitario</h2>
            <p class="text-xs text-slate-500">Filtra los reportes y descarga el informe oficial en PDF o Excel (.xlsx).</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('exports.pdf', request()->query()) }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold">
                <i data-lucide="file-text" class="w-4 h-4"></i> Descargar PDF
            </a>
            <a href="{{ route('exports.excel', request()->query()) }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#16A34A] hover:bg-green-700 text-white text-xs font-bold">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Descargar Excel
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('exports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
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

        <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">

        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-xl bg-[#2563EB] text-white text-xs font-semibold">Aplicar</button>
            <a href="{{ route('exports.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">Limpiar</a>
        </div>
    </form>
</div>

<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Código</th>
                    <th class="px-4 py-3">Título</th>
                    <th class="px-4 py-3">Categoría</th>
                    <th class="px-4 py-3">Sector</th>
                    <th class="px-4 py-3">Prioridad</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3">Entidad</th>
                    <th class="px-4 py-3">Fecha</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($reports as $report)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold text-[#2563EB]">{{ $report->code }}</td>
                        <td class="px-4 py-3 font-medium">{{ $report->title }}</td>
                        <td class="px-4 py-3">{{ $report->category?->name }}</td>
                        <td class="px-4 py-3">{{ $report->sector?->name }}</td>
                        <td class="px-4 py-3">{{ $report->priority->label() }}</td>
                        <td class="px-4 py-3">{{ $report->status->shortLabel() }}</td>
                        <td class="px-4 py-3">{{ $report->responsibleEntity?->name ?? 'Sin asignar' }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $report->reported_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-10 text-center text-slate-500">No hay registros para los filtros seleccionados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reports->hasPages())
        <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-800">{{ $reports->links() }}</div>
    @endif
</div>
@endsection
