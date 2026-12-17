@extends('layouts.app')

@section('page_title', 'Mi perfil')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <form method="POST" action="{{ route('profile.update') }}" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-base font-bold">Datos personales</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Nombre completo *</label>
                <input name="name" type="text" value="{{ old('name', $user->name) }}" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Correo electrónico *</label>
                <input name="email" type="email" value="{{ old('email', $user->email) }}" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Teléfono</label>
                <input name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Sector de Calderón</label>
                <select name="sector_id" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
                    <option value="">Sin especificar</option>
                    @foreach($sectors as $sector)
                        <option value="{{ $sector->id }}" @selected(old('sector_id', $user->sector_id) == $sector->id)>{{ $sector->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Dirección de referencia</label>
            <input name="address" type="text" value="{{ old('address', $user->address) }}"
                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold">Guardar perfil</button>
        </div>
    </form>

    <form method="POST" action="{{ route('profile.password') }}" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-base font-bold">Cambiar contraseña</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Contraseña actual *</label>
                <input name="current_password" type="password" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Nueva contraseña *</label>
                <input name="password" type="password" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Confirmar nueva *</label>
                <input name="password_confirmation" type="password" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-bold">Actualizar contraseña</button>
        </div>
    </form>
</div>
@endsection
