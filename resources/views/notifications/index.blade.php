@extends('layouts.app')

@section('page_title', 'Centro de notificaciones')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h2 class="text-sm font-bold">Historial de notificaciones</h2>
        @if(auth()->user()->unreadNotifications()->count() > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="text-xs font-semibold text-[#2563EB] hover:underline">Marcar todas como leídas</button>
            </form>
        @endif
    </div>

    <div class="divide-y divide-slate-100 dark:divide-slate-800">
        @forelse($notifications as $notification)
            <div class="p-4 flex items-center justify-between gap-4 {{ is_null($notification->read_at) ? 'bg-blue-50/50 dark:bg-blue-950/20' : '' }}">
                <div>
                    <p class="text-sm font-bold">{{ $notification->data['title'] ?? 'Notificación' }}</p>
                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">{{ $notification->data['message'] ?? '' }}</p>
                    <p class="text-[11px] text-slate-400 mt-1">{{ $notification->created_at->format('d/m/Y H:i') }} ({{ $notification->created_at->diffForHumans() }})</p>
                </div>
                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 shrink-0">
                        {{ is_null($notification->read_at) ? 'Abrir' : 'Ver' }}
                    </button>
                </form>
            </div>
        @empty
            <div class="p-12 text-center text-sm text-slate-500">No tienes notificaciones registradas.</div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="px-6 py-3 border-t border-slate-200 dark:border-slate-800">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
