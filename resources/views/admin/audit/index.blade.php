@extends('layouts.app')

@section('page_title', 'Registros de auditoría')

@section('content')
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4">
    <form method="GET" action="{{ route('admin.audit.index') }}" class="flex gap-3">
        <input type="text" name="action" value="{{ request('action') }}" placeholder="Filtrar por acción (ej. report.created, auth.login)..."
            class="flex-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] text-white text-xs font-semibold">Filtrar</button>
    </form>
</div>

<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Fecha y hora</th>
                    <th class="px-4 py-3">Usuario</th>
                    <th class="px-4 py-3">Acción</th>
                    <th class="px-4 py-3">Descripción</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-slate-500">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $log->user?->name ?? 'Sistema / Invitado' }}</td>
                        <td class="px-4 py-3 font-mono text-[#2563EB]">{{ $log->action }}</td>
                        <td class="px-4 py-3">{{ $log->description }}</td>
                        <td class="px-4 py-3 font-mono text-slate-400">{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No hay registros de auditoría aún.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-800">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
