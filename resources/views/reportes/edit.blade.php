@extends('layouts.app')

@section('page_title', 'Editar reporte ' . $report->code)

@section('content')
<div class="max-w-4xl mx-auto">
    <form method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data"
        class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="flex items-center justify-between">
            <div>
                <span class="text-xs font-mono font-bold text-[#2563EB]">{{ $report->code }}</span>
                <h2 class="text-lg font-extrabold">Editar información del reporte</h2>
            </div>
            <a href="{{ route('reports.show', $report) }}" class="text-xs font-semibold text-slate-500 hover:underline">Volver al detalle</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Categoría *</label>
                <select name="category_id" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $report->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Sector *</label>
                <select name="sector_id" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                    @foreach($sectors as $sector)
                        <option value="{{ $sector->id }}" @selected(old('sector_id', $report->sector_id) == $sector->id)>{{ $sector->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1.5">Título *</label>
            <input name="title" type="text" value="{{ old('title', $report->title) }}" required
                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1.5">Descripción *</label>
            <textarea name="description" rows="4" required
                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">{{ old('description', $report->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Dirección o referencia *</label>
                <input name="address_reference" type="text" value="{{ old('address_reference', $report->address_reference) }}" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Prioridad</label>
                <select name="priority" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                    @foreach($priorities as $priority)
                        <option value="{{ $priority->value }}" @selected(old('priority', $report->priority->value) == $priority->value)>{{ $priority->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Latitud</label>
                <input name="latitude" type="text" value="{{ old('latitude', $report->latitude) }}"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-xs font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Longitud</label>
                <input name="longitude" type="text" value="{{ old('longitude', $report->longitude) }}"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-xs font-mono">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1.5">Agregar más fotografías (opcional)</label>
            <input name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp"
                class="w-full rounded-xl border border-dashed border-slate-300 dark:border-slate-700 p-3 text-xs">
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
            <a href="{{ route('reports.show', $report) }}" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">Cancelar</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold">Guardar cambios</button>
        </div>
    </form>
</div>
@endsection
