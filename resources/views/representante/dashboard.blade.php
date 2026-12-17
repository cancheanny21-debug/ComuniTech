@extends('layouts.app')

@section('page_title', 'Panel de Representante Comunitario')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold">Bienvenido, {{ $user->name }}</h2>
            <p class="text-xs text-slate-500">Gestión, validación y seguimiento de reportes en la comunidad de Calderón.</p>
        </div>
        <a href="{{ route('announcements.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#16A34A] hover:bg-green-700 text-white text-xs font-semibold">
            <i data-lucide="megaphone" class="w-4 h-4"></i> Publicar aviso
        </a>
    </div>

    @include('partials.management-dashboard')
@endsection
