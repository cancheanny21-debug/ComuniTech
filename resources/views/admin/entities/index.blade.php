@extends('layouts.app')

@section('page_title', 'Entidades responsables')

@section('content')
<div x-data="{
    editModal: false,
    editUrl: '',
    editName: '',
    editType: 'Agua potable',
    editPhone: '',
    editEmail: '',
    editAddress: '',
    editObservations: '',
    editActive: true,
    openEdit(ent, url) {
        this.editUrl = url;
        this.editName = ent.name;
        this.editType = ent.service_type;
        this.editPhone = ent.phone || '';
        this.editEmail = ent.email || '';
        this.editAddress = ent.address || '';
        this.editObservations = ent.observations || '';
        this.editActive = Boolean(ent.is_active);
        this.editModal = true;
    }
}" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 h-fit">
        <h2 class="text-sm font-bold mb-4">Registrar entidad responsable</h2>
        <form method="POST" action="{{ route('admin.entities.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">Nombre de la entidad *</label>
                <input name="name" type="text" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Tipo de servicio *</label>
                <select name="service_type" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    <option value="Agua potable">Agua potable</option>
                    <option value="Energía eléctrica">Energía eléctrica</option>
                    <option value="Obras públicas">Obras públicas</option>
                    <option value="Recolección de residuos">Recolección de residuos</option>
                    <option value="Administración comunitaria">Administración comunitaria</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1">Teléfono</label>
                    <input name="phone" type="text" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Correo electrónico</label>
                    <input name="email" type="email" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Dirección</label>
                <input name="address" type="text" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Observaciones</label>
                <textarea name="observations" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2563EB] text-white text-xs font-bold">Registrar entidad</button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Entidad</th>
                        <th class="px-4 py-3">Servicio</th>
                        <th class="px-4 py-3">Contacto</th>
                        <th class="px-4 py-3">Reportes</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($entities as $entity)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-bold">{{ $entity->name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $entity->address }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $entity->service_type }}</td>
                            <td class="px-4 py-3 text-slate-500">
                                {{ $entity->phone ?? '-' }}<br>{{ $entity->email ?? '' }}
                            </td>
                            <td class="px-4 py-3 font-bold">{{ $entity->reports_count }}</td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <button type="button" @click="openEdit(@js($entity), '{{ route('admin.entities.update', $entity) }}')" class="text-[#2563EB] font-semibold hover:underline">Editar</button>
                                <form method="POST" action="{{ route('admin.entities.destroy', $entity) }}" onsubmit="return confirm('¿Eliminar esta entidad?')" class="inline">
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
    </div>

    <!-- Modal de edición de entidad -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 w-full max-w-lg p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold">Editar entidad responsable</h3>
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
                    <label class="block text-xs font-semibold mb-1">Tipo de servicio *</label>
                    <select name="service_type" x-model="editType" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                        <option value="Agua potable">Agua potable</option>
                        <option value="Energía eléctrica">Energía eléctrica</option>
                        <option value="Obras públicas">Obras públicas</option>
                        <option value="Recolección de residuos">Recolección de residuos</option>
                        <option value="Administración comunitaria">Administración comunitaria</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Teléfono</label>
                        <input name="phone" type="text" x-model="editPhone" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Correo electrónico</label>
                        <input name="email" type="email" x-model="editEmail" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Dirección</label>
                    <input name="address" type="text" x-model="editAddress" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Observaciones</label>
                    <textarea name="observations" rows="2" x-model="editObservations" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs"></textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" x-model="editActive" class="rounded border-slate-300">
                    Entidad activa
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
