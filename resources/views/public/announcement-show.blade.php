@extends('layouts.public')

@section('title', $announcement->title . ' — ComuniTech')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <a href="{{ route('announcements.public') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#2563EB] hover:underline">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Volver a avisos comunitarios
    </a>

    <article class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        @if($announcement->imageUrl())
            <img src="{{ $announcement->imageUrl() }}" alt="{{ $announcement->title }}" class="w-full max-h-96 object-cover">
        @endif
        <div class="p-6 sm:p-8 space-y-4">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-xs font-semibold px-3 py-1 rounded-full {{ $announcement->type->badgeClasses() }}">
                    {{ $announcement->type->label() }}
                </span>
                @if($announcement->sector)
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800">
                        Sector: {{ $announcement->sector->name }}
                    </span>
                @endif
                <span class="text-xs text-slate-400">{{ $announcement->published_at?->format('d/m/Y H:i') }}</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] dark:text-white">{{ $announcement->title }}</h1>

            <div class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                {{ $announcement->content }}
            </div>

            <div class="pt-4 border-t border-slate-200 dark:border-slate-800 text-xs text-slate-500 flex flex-wrap justify-between gap-2">
                <span><strong>Fuente:</strong> {{ $announcement->source ?? 'ComuniTech Calderón' }}</span>
                <span><strong>Publicado por:</strong> {{ $announcement->author?->name }}</span>
            </div>
        </div>
    </article>
</div>
@endsection
