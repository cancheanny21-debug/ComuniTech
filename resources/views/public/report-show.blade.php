@extends('layouts.public')

@section('title', $report->code . ' — Seguimiento de reporte | ComuniTech')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <a href="{{ route('public.reports') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#2563EB] hover:underline">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Volver a reportes públicos
    </a>

    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="text-sm font-mono font-bold text-[#2563EB] bg-[#DBEAFE] dark:bg-blue-950/60 px-3 py-1.5 rounded-xl">
                    {{ $report->code }}
                </span>
                <span class="text-xs font-semibold px-3 py-1 rounded-full border {{ $report->status->badgeClasses() }}">
                    {{ $report->status->label() }}
                </span>
                <span class="text-xs font-semibold px-3 py-1 rounded-full border {{ $report->priority->badgeClasses() }}">
                    Prioridad: {{ $report->priority->label() }}
                </span>
            </div>
            <span class="text-xs text-slate-500">Registrado el {{ $report->reported_at->format('d/m/Y H:i') }}</span>
        </div>

        <div>
            <h1 class="text-2xl font-extrabold text-[#0F172A] dark:text-white">{{ $report->title }}</h1>
            <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $report->description }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-2xl bg-[#F8FAFC] dark:bg-slate-800/60 border border-slate-200 dark:border-slate-800 text-xs">
            <div>
                <span class="text-slate-500 block">Categoría</span>
                <span class="font-bold text-sm" style="color: {{ $report->category->color }}">{{ $report->category->name }}</span>
            </div>
            <div>
                <span class="text-slate-500 block">Sector / Ubicación</span>
                <span class="font-bold text-sm">{{ $report->publicLocationLabel() }}</span>
            </div>
            <div>
                <span class="text-slate-500 block">Entidad responsable</span>
                <span class="font-bold text-sm">{{ $report->responsibleEntity?->name ?? 'Pendiente de asignación' }}</span>
            </div>
        </div>

        @if($report->images->isNotEmpty())
            <div>
                <h2 class="text-sm font-bold mb-3">Evidencias fotográficas</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($report->images as $image)
                        <a href="{{ $image->url() }}" target="_blank" class="block rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 aspect-square bg-slate-100">
                            <img src="{{ $image->url() }}" alt="Evidencia {{ $report->code }}" class="w-full h-full object-cover">
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Línea de tiempo visual -->
        <div>
            <h2 class="text-base font-bold mb-4">Línea de tiempo del seguimiento</h2>
            <ol class="relative border-s border-slate-200 dark:border-slate-700 ms-3 space-y-5">
                @foreach($report->statusHistories as $history)
                    <li class="ms-6">
                        <span class="absolute -start-2.5 flex items-center justify-center w-5 h-5 rounded-full bg-[#2563EB] ring-4 ring-white dark:ring-slate-900"></span>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border {{ $history->new_status->badgeClasses() }}">
                                {{ $history->new_status->label() }}
                            </span>
                            <time class="text-xs text-slate-400">{{ $history->changed_at->format('d/m/Y H:i') }}</time>
                        </div>
                        @if($history->observations)
                            <p class="mt-1.5 text-xs text-slate-600 dark:text-slate-300">{{ $history->observations }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</div>
@endsection
