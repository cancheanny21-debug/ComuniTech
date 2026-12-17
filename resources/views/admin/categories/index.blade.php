@extends('layouts.app')

@section('page_title', 'Categorías de problemas comunitarios')

@section('content')
<div x-data="{
    editModal: false,
    editUrl: '',
    editName: '',
    editDescription: '',
    editIcon: 'alert-circle',
    editColor: '#2563EB',
    editEmergency: false,
    editActive: true,
    openEdit(cat, url) {
        this.editUrl = url;
        this.editName = cat.name;
        this.editDescription = cat.description || '';
        this.editIcon = cat.icon;
        this.editColor = cat.color;
        this.editEmergency = Boolean(cat.has_emergency_notice);
        this.editActive = Boolean(cat.is_active);
        this.editModal = true;
    }
}" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 h-fit">
        <h2 class="text-sm font-bold mb-4">Nueva categoría</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">Nombre *</label>
                <input name="name" type="text" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Icono Lucide *</label>
                    <input name="icon" type="text" value="alert-circle" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Color *</label>
                    <input name="color" type="color" value="#2563EB" required class="w-full h-9 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-1 py-1">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Descripción</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs"></textarea>
            </div>
            <label class="flex items-center gap-2 text-xs">
                <input type="checkbox" name="has_emergency_notice" value="1" class="rounded border-slate-300">
                Mostrar advertencia de emergencia (ECU 911)
            </label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2563EB] text-white text-xs font-bold">Crear categoría</button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Categoría</th>
                    <th class="px-4 py-3">Icono / Color</th>
                    <th class="px-4 py-3">Reportes</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($categories as $category)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-bold">{{ $category->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $category->description }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-white text-[11px]" style="background-color: {{ $category->color }}">
                                <i data-lucide="{{ $category->icon }}" class="w-3.5 h-3.5"></i>
                                {{ $category->icon }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-bold">{{ $category->reports_count }}</td>
                        <td class="px-4 py-3">{{ $category->is_active ? 'Activa' : 'Inactiva' }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <button type="button" @click="openEdit(@js($category), '{{ route('admin.categories.update', $category) }}')" class="text-[#2563EB] font-semibold hover:underline">Editar</button>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('¿Eliminar esta categoría?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal de edición -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 w-full max-w-md p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold">Editar categoría</h3>
                <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form method="POST" :action="editUrl" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold mb-1">Nombre *</label>
                    <input name="name" type="text" x-model="editName" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Icono Lucide *</label>
                        <input name="icon" type="text" x-model="editIcon" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Color *</label>
                        <input name="color" type="color" x-model="editColor" required class="w-full h-9 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-1 py-1">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Descripción</label>
                    <textarea name="description" rows="2" x-model="editDescription" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs"></textarea>
                </div>
                <div class="flex flex-col gap-2 text-xs">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="has_emergency_notice" value="1" x-model="editEmergency" class="rounded border-slate-300">
                        Advertencia ECU 911
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" x-model="editActive" class="rounded border-slate-300">
                        Categoría activa
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">Cancelar</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] text-white text-xs font-bold">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
