@extends('layouts.app')

@section('page_title', 'Sectores y barrios de Calderón')

@section('content')
<div x-data="{
    editModal: false,
    editUrl: '',
    editName: '',
    editDescription: '',
    editActive: true,
    openEdit(sec, url) {
        this.editUrl = url;
        this.editName = sec.name;
        this.editDescription = sec.description || '';
        this.editActive = Boolean(sec.is_active);
        this.editModal = true;
    }
}" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 h-fit">
        <h2 class="text-sm font-bold mb-4">Agregar sector</h2>
        <form method="POST" action="{{ route('admin.sectors.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">Nombre del sector *</label>
                <input name="name" type="text" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Descripción</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Latitud ref.</label>
                    <input name="latitude" type="text" placeholder="-0.0985" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Longitud ref.</label>
                    <input name="longitude" type="text" placeholder="-78.4231" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2563EB] text-white text-xs font-bold">Registrar sector</button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Sector</th>
                    <th class="px-4 py-3">Reportes</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($sectors as $sector)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-bold">{{ $sector->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $sector->description }}</p>
                        </td>
                        <td class="px-4 py-3 font-bold">{{ $sector->reports_count }}</td>
                        <td class="px-4 py-3">{{ $sector->is_active ? 'Activo' : 'Inactivo' }}</td>
                        <td class="px-4 py-3 text-right">
                            <button type="button" @click="openEdit(@js($sector), '{{ route('admin.sectors.update', $sector) }}')" class="text-[#2563EB] font-semibold hover:underline">Editar</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal de edición de sector -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 w-full max-w-md p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold">Editar sector</h3>
                <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form method="POST" :action="editUrl" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold mb-1">Nombre *</label>
                    <input name="name" type="text" x-model="editName" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Descripción</label>
                    <textarea name="description" rows="2" x-model="editDescription" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs"></textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" x-model="editActive" class="rounded border-slate-300">
                    Sector activo
                </label>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">Cancelar</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] text-white text-xs font-bold">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
