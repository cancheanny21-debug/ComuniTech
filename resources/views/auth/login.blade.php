@extends('layouts.public')

@section('title', 'Iniciar sesión — ComuniTech')

@section('content')
<div class="max-w-md mx-auto px-4 py-12 sm:py-16">
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-lg p-6 sm:p-8">
        <div class="text-center mb-6">
            <x-logo size="md" class="justify-center" />
            <h1 class="mt-4 text-2xl font-extrabold text-[#0F172A] dark:text-white">Iniciar sesión</h1>
            <p class="mt-1 text-sm text-slate-500">Accede a tu cuenta comunitaria de Calderón</p>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 px-4 py-3 text-xs text-red-700 dark:text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                    placeholder="ejemplo@correo.com">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Contraseña</label>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-400">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#2563EB] focus:ring-[#2563EB]">
                    Recordar sesión
                </label>
            </div>

            <button type="submit"
                class="w-full py-3 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition-colors">
                Ingresar a ComuniTech
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            ¿Aún no tienes cuenta?
            <a href="{{ route('register') }}" class="font-bold text-[#2563EB] hover:underline">Regístrate aquí</a>
        </p>

        @if(app()->environment('local'))
            <div class="mt-6 pt-5 border-t border-slate-200 dark:border-slate-800">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Cuentas de demostración (entorno local)</p>
                <div class="space-y-1.5 text-[11px] text-slate-500 dark:text-slate-400">
                    <p><strong>Ciudadano:</strong> ciudadano@comunitech.ec / ComuniTech2027!</p>
                    <p><strong>Representante:</strong> representante@comunitech.ec / ComuniTech2027!</p>
                    <p><strong>Administrador:</strong> admin@comunitech.ec / ComuniTech2027!</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
