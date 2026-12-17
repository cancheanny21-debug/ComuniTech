@extends('layouts.app')

@section('page_title', 'Administración de avisos comunitarios')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('announcements.index') }}" class="flex items-center gap-2">
        <select name="type" onchange="this.form.submit()" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-xs">
            <option value="">Todos los tipos</option>
            @foreach($types as $type)
                <option value="{{ $type->value }}" @selected(request('type') == $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('announcements.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold">
        <i data-lucide="plus" class="w-4 h-4"></i> Nuevo aviso
    </a>
</div>

<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3">Título</th>
                    <th class="px-5 py-3">Tipo</th>
                    <th class="px-5 py-3">Sector</th>
                    <th class="px-5 py-3">Estado</th>
                    <th class="px-5 py-3">Fecha</th>
                    <th class="px-5 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($announcements as $announcement)
                    <tr>
                        <td class="px-5 py-3 font-semibold">{{ $announcement->title }}</td>
                        <td class="px-5 py-3"><span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $announcement->type->badgeClasses() }}">{{ $announcement->type->label() }}</span></td>
                        <td class="px-5 py-3">{{ $announcement->sector?->name ?? 'Toda la parroquia' }}</td>
                        <td class="px-5 py-3">{{ $announcement->is_published ? 'Publicado' : 'Borrador' }}</td>
                        <td class="px-5 py-3 text-slate-500">{{ $announcement->published_at?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('announcements.edit', $announcement) }}" class="font-semibold text-[#2563EB] hover:underline">Editar</a>
                            <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" class="inline" onsubmit="return confirm('¿Eliminar este aviso?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No hay avisos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($announcements->hasPages())
        <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">{{ $announcements->links() }}</div>
    @endif
</div>
@endsection
