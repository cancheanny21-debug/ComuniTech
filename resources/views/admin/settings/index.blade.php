@extends('layouts.app')

@section('page_title', 'Configuración del sistema')

@section('content')
<div class="max-w-3xl mx-auto">
    <form method="POST" action="{{ route('admin.settings.update') }}"
        class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <h2 class="text-base font-bold">Parámetros generales de ComuniTech</h2>
            <p class="text-xs text-slate-500">Ajusta el comportamiento global de reportes, seguridad y comunidad.</p>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach($settings as $setting)
                <div class="py-4 space-y-1.5">
                    <label class="block text-xs font-bold">{{ $setting->label }}</label>
                    @if($setting->description)
                        <p class="text-[11px] text-slate-500">{{ $setting->description }}</p>
                    @endif

                    @if($setting->type === 'boolean')
                        <label class="inline-flex items-center gap-2 pt-1 text-xs">
                            <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" @checked($setting->value == '1')
                                class="rounded border-slate-300 text-[#2563EB]">
                            Habilitado
                        </label>
                    @elseif($setting->type === 'text')
                        <textarea name="settings[{{ $setting->key }}]" rows="3"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">{{ $setting->value }}</textarea>
                    @else
                        <input name="settings[{{ $setting->key }}]" type="{{ $setting->type === 'integer' ? 'number' : 'text' }}" value="{{ $setting->value }}"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    @endif
                </div>
            @endforeach
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold">Guardar configuraciones</button>
        </div>
    </form>
</div>
@endsection
