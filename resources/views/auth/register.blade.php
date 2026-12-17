@extends('layouts.public')

@section('title', 'Registro ciudadano — ComuniTech')

@section('content')
<div class="max-w-lg mx-auto px-4 py-10 sm:py-14">
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-lg p-6 sm:p-8">
        <div class="text-center mb-6">
            <x-logo size="md" class="justify-center" />
            <h1 class="mt-4 text-2xl font-extrabold text-[#0F172A] dark:text-white">Crear cuenta ciudadana</h1>
            <p class="mt-1 text-sm text-slate-500">Únete a ComuniTech para reportar y dar seguimiento en Calderón</p>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 px-4 py-3 text-xs text-red-700 dark:text-red-300 space-y-1">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Nombre completo *</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                    placeholder="Ej. María Fernanda Quito">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Correo electrónico *</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                        placeholder="correo@ejemplo.com">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Teléfono</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                        placeholder="0999999999">
                </div>
            </div>

            <div>
                <label for="sector_id" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Sector o barrio de Calderón</label>
                <select id="sector_id" name="sector_id"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]">
                    <option value="">Selecciona tu sector</option>
                    @foreach($sectors as $sector)
                        <option value="{{ $sector->id }}" @selected(old('sector_id') == $sector->id)>{{ $sector->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="address" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Dirección de referencia (privada)</label>
                <input id="address" name="address" type="text" value="{{ old('address') }}"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                    placeholder="Calle principal y transversal">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Contraseña *</label>
                    <input id="password" name="password" type="password" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                        placeholder="Mínimo 8 caracteres">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Confirmar contraseña *</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                        placeholder="Repite tu contraseña">
                </div>
            </div>

            <button type="submit"
                class="w-full py-3 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition-colors">
                Registrarme como ciudadano
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            ¿Ya tienes una cuenta?
            <a href="{{ route('login') }}" class="font-bold text-[#2563EB] hover:underline">Inicia sesión</a>
        </p>
    </div>
</div>
@endsection
