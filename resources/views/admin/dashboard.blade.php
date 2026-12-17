@extends('layouts.app')

@section('page_title', 'Panel Administrativo')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold">Bienvenido, {{ $user->name }}</h2>
            <p class="text-xs text-slate-500">Vista integral de administración y monitoreo comunitario de Calderón.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('exports.pdf') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">
                <i data-lucide="file-text" class="w-4 h-4 text-red-600"></i> PDF
            </a>
            <a href="{{ route('exports.excel') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-[#16A34A]"></i> Excel
            </a>
        </div>
    </div>

    @include('partials.management-dashboard')
@endsection
