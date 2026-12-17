@extends('layouts.app')

@section('page_title', 'Publicar aviso comunitario')

@section('content')
<div class="max-w-3xl mx-auto">
    <form method="POST" action="{{ route('announcements.store') }}" enctype="multipart/form-data"
        class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Tipo de aviso *</label>
                <select name="type" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    @foreach($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type') == $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Sector (opcional)</label>
                <select name="sector_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="">Toda la parroquia Calderón</option>
                    @foreach($sectors as $sector)
                        <option value="{{ $sector->id }}" @selected(old('sector_id') == $sector->id)>{{ $sector->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Título del aviso *</label>
            <input name="title" type="text" value="{{ old('title') }}" required
                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Contenido *</label>
            <textarea name="content" rows="5" required
                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">{{ old('content') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Fuente del comunicado</label>
                <input name="source" type="text" value="{{ old('source') }}" placeholder="Ej. GAD Parroquial de Calderón"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Imagen opcional</label>
                <input name="image" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs pt-1">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-2 text-xs">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-[#2563EB]">
                Publicar inmediatamente (notificar a ciudadanos)
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_pinned" value="1" class="rounded border-slate-300 text-[#2563EB]">
                Fijar aviso en la parte superior
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
            <a href="{{ route('announcements.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">Cancelar</a>
            <button type="submit" class="px-6 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold">Publicar aviso</button>
        </div>
    </form>
</div>
@endsection
