@extends('layouts.public')

@section('title', 'Avisos comunitarios — ComuniTech')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] dark:text-white">Avisos comunitarios de Calderón</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Comunicados oficiales locales, cortes programados, reuniones y jornadas comunitarias.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($announcements as $announcement)
            <article class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden flex flex-col justify-between">
                @if($announcement->imageUrl())
                    <img src="{{ $announcement->imageUrl() }}" alt="{{ $announcement->title }}" class="w-full h-44 object-cover">
                @endif
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full {{ $announcement->type->badgeClasses() }}">
                                {{ $announcement->type->label() }}
                            </span>
                            @if($announcement->is_pinned)
                                <span class="text-[11px] font-bold text-[#2563EB]">Fijado</span>
                            @endif
                        </div>
                        <h2 class="font-bold text-base text-[#0F172A] dark:text-white">{{ $announcement->title }}</h2>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 line-clamp-3">{{ $announcement->content }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                        <span>{{ $announcement->published_at?->format('d/m/Y') }}</span>
                        <a href="{{ route('announcements.public.show', $announcement) }}" class="font-semibold text-[#2563EB] hover:underline">Leer completo</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="md:col-span-3 bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center text-sm text-slate-500">
                No existen avisos comunitarios publicados en este momento.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $announcements->links() }}</div>
</div>
@endsection
