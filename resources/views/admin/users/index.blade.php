@extends('layouts.app')

@section('page_title', 'Administración de usuarios y roles')

@section('content')
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre o correo..."
            class="flex-1 min-w-[220px] rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
        <select name="role" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
            <option value="">Todos los roles</option>
            @foreach($roles as $role)
                <option value="{{ $role->name }}" @selected(request('role') == $role->name)>{{ $role->display_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] text-white text-xs font-semibold">Filtrar</button>
    </form>
</div>

<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Usuario</th>
                    <th class="px-4 py-3">Correo</th>
                    <th class="px-4 py-3">Sector</th>
                    <th class="px-4 py-3">Rol</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Guardar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($users as $u)
                    <tr>
                        <form method="POST" action="{{ route('admin.users.update', $u) }}">
                            @csrf
                            @method('PUT')
                            <td class="px-4 py-3 font-semibold">{{ $u->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $u->email }}</td>
                            <td class="px-4 py-3">
                                <select name="sector_id" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs">
                                    <option value="">Sin sector</option>
                                    @foreach($sectors as $sector)
                                        <option value="{{ $sector->id }}" @selected($u->sector_id == $sector->id)>{{ $sector->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-3">
                                <select name="role_id" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" @selected($u->hasRole($role->name))>{{ $role->display_name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-3">
                                <select name="is_active" class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs">
                                    <option value="1" @selected($u->is_active)>Activo</option>
                                    <option value="0" @selected(!$u->is_active)>Inactivo</option>
                                </select>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#2563EB] text-white text-xs font-semibold">Actualizar</button>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-800">{{ $users->links() }}</div>
    @endif
</div>
@endsection
