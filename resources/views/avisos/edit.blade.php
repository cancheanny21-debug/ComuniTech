@extends('layouts.app')

@section('page_title', 'Editar aviso comunitario')

@section('content')
<div class="max-w-3xl mx-auto">
    <form method="POST" action="{{ route('announcements.update', $announcement) }}" enctype="multipart/form-data"
        class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Tipo de aviso *</label>
                <select name="type" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    @foreach($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type', $announcement->type->value) == $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Sector</label>
                <select name="sector_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="">Toda la parroquia Calderón</option>
                    @foreach($sectors as $sector)
                        <option value="{{ $sector->id }}" @selected(old('sector_id', $announcement->sector_id) == $sector->id)>{{ $sector->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Título *</label>
            <input name="title" type="text" value="{{ old('title', $announcement->title) }}" required
                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Contenido *</label>
            <textarea name="content" rows="5" required
                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">{{ old('content', $announcement->content) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Fuente</label>
                <input name="source" type="text" value="{{ old('source', $announcement->source) }}"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Cambiar imagen (opcional)</label>
                <input name="image" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs pt-1">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-2 text-xs">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_published" value="1" @checked($announcement->is_published) class="rounded border-slate-300 text-[#2563EB]">
                Publicado
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_pinned" value="1" @checked($announcement->is_pinned) class="rounded border-slate-300 text-[#2563EB]">
                Fijado
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
            <a href="{{ route('announcements.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">Cancelar</a>
            <button type="submit" class="px-6 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold">Guardar cambios</button>
        </div>
    </form>
</div>
@endsection
