@extends('layouts.app')

@section('page_title', 'Mi Panel Ciudadano')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-xl font-extrabold">Hola, {{ $user->name }}</h2>
        <p class="text-xs text-slate-500">Comunica problemas comunitarios y da seguimiento en tiempo real.</p>
    </div>
    <a href="{{ route('reports.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-sm">
        <i data-lucide="plus-circle" class="w-4 h-4"></i>
        Reportar un problema
    </a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <span class="text-xs font-semibold text-slate-500">Mis reportes</span>
        <p class="mt-2 text-3xl font-extrabold">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <span class="text-xs font-semibold text-slate-500">Pendientes</span>
        <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $stats['pendientes'] }}</p>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <span class="text-xs font-semibold text-slate-500">En gestión</span>
        <p class="mt-2 text-3xl font-extrabold text-[#2563EB]">{{ $stats['en_proceso'] }}</p>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
        <span class="text-xs font-semibold text-slate-500">Resueltos</span>
        <p class="mt-2 text-3xl font-extrabold text-[#16A34A]">{{ $stats['resueltos'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-sm font-bold">Mis reportes recientes</h3>
            <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">Ver todos</a>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($recentReports as $report)
                <div class="p-4 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-mono font-bold text-[#2563EB]">{{ $report->code }}</span>
                            <span class="text-[11px] px-2 py-0.5 rounded-full border {{ $report->status->badgeClasses() }}">{{ $report->status->shortLabel() }}</span>
                        </div>
                        <p class="mt-1 text-sm font-semibold truncate">{{ $report->title }}</p>
                        <p class="text-xs text-slate-500">{{ $report->category->name }} · {{ $report->sector->name }}</p>
                    </div>
                    <a href="{{ route('reports.show', $report) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-semibold hover:bg-slate-50 dark:hover:bg-slate-800 shrink-0">Seguimiento</a>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-500">
                    Aún no has registrado ningún reporte. ¡Comienza reportando una necesidad en tu sector!
                </div>
            @endforelse
        </div>
    </div>

    <div class="lg:col-span-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
        <h3 class="text-sm font-bold">Avisos comunitarios</h3>
        <div class="space-y-3">
            @forelse($announcements as $announcement)
                <a href="{{ route('announcements.public.show', $announcement) }}" class="block p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 hover:border-[#2563EB] border border-transparent transition-colors">
                    <span class="text-[10px] font-bold uppercase text-[#2563EB]">{{ $announcement->type->label() }}</span>
                    <p class="text-xs font-bold mt-1">{{ $announcement->title }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">{{ $announcement->published_at?->format('d/m/Y') }}</p>
                </a>
            @empty
                <p class="text-xs text-slate-500">No hay avisos publicados.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
