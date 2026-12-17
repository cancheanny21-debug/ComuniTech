@extends('layouts.app')

@section('page_title', 'Seguimiento — ' . $report->code)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Columna principal -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-mono font-bold text-[#2563EB] bg-[#DBEAFE] px-3 py-1 rounded-xl">{{ $report->code }}</span>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full border {{ $report->status->badgeClasses() }}">{{ $report->status->label() }}</span>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full border {{ $report->priority->badgeClasses() }}">Prioridad: {{ $report->priority->label() }}</span>
                </div>
                <div class="flex items-center gap-2">
                    @can('update', $report)
                        <a href="{{ route('reports.edit', $report) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-xs font-semibold">Editar</a>
                    @endcan
                    @can('delete', $report)
                        <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('¿Seguro deseas eliminar este reporte?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold">Eliminar</button>
                        </form>
                    @endcan
                </div>
            </div>

            <div>
                <h2 class="text-xl font-extrabold">{{ $report->title }}</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $report->description }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 text-xs">
                <div><span class="text-slate-500 block">Categoría</span><strong>{{ $report->category->name }}</strong></div>
                <div><span class="text-slate-500 block">Sector</span><strong>{{ $report->sector->name }}</strong></div>
                <div><span class="text-slate-500 block">Dirección / Referencia</span><strong>{{ $report->address_reference }}</strong></div>
                <div><span class="text-slate-500 block">Ciudadano responsable</span><strong>{{ $report->user->name }}</strong></div>
                <div><span class="text-slate-500 block">Entidad asignada</span><strong>{{ $report->responsibleEntity?->name ?? 'Sin asignar' }}</strong></div>
                <div><span class="text-slate-500 block">Fecha de registro</span><strong>{{ $report->reported_at->format('d/m/Y H:i') }}</strong></div>
            </div>

            @if($report->images->isNotEmpty())
                <div x-data="{ previewUrl: null }">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Evidencias fotográficas</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($report->images as $image)
                            <div class="relative group rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 aspect-square">
                                <button type="button" @click="previewUrl = '{{ $image->url() }}'" class="block w-full h-full cursor-zoom-in">
                                    <img src="{{ $image->url() }}" alt="Evidencia" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                                </button>
                                @can('update', $report)
                                    <form method="POST" action="{{ route('reports.images.destroy', [$report, $image]) }}" class="absolute top-1.5 right-1.5">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 rounded-lg bg-red-600 text-white text-[10px] opacity-90 hover:opacity-100">✕</button>
                                    </form>
                                @endcan
                            </div>
                        @endforeach
                    </div>

                    <!-- Modal de vista previa -->
                    <div x-show="previewUrl" x-cloak @click="previewUrl = null" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-4">
                        <div class="relative max-w-3xl w-full" @click.stop>
                            <button type="button" @click="previewUrl = null" class="absolute -top-10 right-0 text-white text-sm font-bold px-3 py-1 rounded-lg bg-slate-800/80 hover:bg-slate-700">Cerrar ✕</button>
                            <img :src="previewUrl" alt="Evidencia ampliada" class="w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl">
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Línea de tiempo visual -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
            <h3 class="text-sm font-bold mb-4">Línea de tiempo de seguimiento</h3>
            <ol class="relative border-s border-slate-200 dark:border-slate-700 ms-3 space-y-5">
                @foreach($report->statusHistories as $history)
                    <li class="ms-6">
                        <span class="absolute -start-2.5 flex items-center justify-center w-5 h-5 rounded-full bg-[#2563EB] ring-4 ring-white dark:ring-slate-900"></span>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border {{ $history->new_status->badgeClasses() }}">
                                    {{ $history->new_status->label() }}
                                </span>
                                @if($history->user)
                                    <span class="text-[11px] text-slate-500">por {{ $history->user->name }}</span>
                                @endif
                            </div>
                            <time class="text-[11px] text-slate-400">{{ $history->changed_at->format('d/m/Y H:i') }}</time>
                        </div>
                        @if($history->observations)
                            <p class="mt-1.5 text-xs text-slate-600 dark:text-slate-300">{{ $history->observations }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>

        <!-- Gestiones ante entidades -->
        @if($report->assignments->isNotEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-3">
                <h3 class="text-sm font-bold">Gestiones registradas ante entidades responsables</h3>
                <div class="space-y-3">
                    @foreach($report->assignments as $assignment)
                        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <strong class="text-[#2563EB]">{{ $assignment->responsibleEntity->name }}</strong>
                                <span class="text-slate-400">{{ $assignment->assigned_at->format('d/m/Y H:i') }}</span>
                            </div>
                            @if($assignment->reference_document || $assignment->management_channel)
                                <p class="text-slate-500">
                                    Canal: {{ $assignment->management_channel ?? 'No especificado' }} · Doc: {{ $assignment->reference_document ?? 'N/A' }}
                                </p>
                            @endif
                            <p class="text-slate-700 dark:text-slate-300">{{ $assignment->management_notes }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Comentarios -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
            <h3 class="text-sm font-bold">Comentarios y observaciones</h3>
            <div class="space-y-3">
                @forelse($report->comments as $comment)
                    @if(!$comment->is_internal || auth()->user()->isAdmin() || auth()->user()->isRepresentative())
                        <div class="p-3.5 rounded-xl {{ $comment->is_internal ? 'bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800' : 'bg-slate-50 dark:bg-slate-800/50' }} text-xs">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold">{{ $comment->user->name }} @if($comment->is_internal) <span class="text-amber-700">(Nota interna)</span> @endif</span>
                                <span class="text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-slate-700 dark:text-slate-300">{{ $comment->body }}</p>
                        </div>
                    @endif
                @empty
                    <p class="text-xs text-slate-500">Aún no hay comentarios en este reporte.</p>
                @endforelse
            </div>

            @if($allowComments || auth()->user()->isAdmin() || auth()->user()->isRepresentative())
                <form method="POST" action="{{ route('reports.comments.store', $report) }}" class="space-y-3 pt-2 border-t border-slate-200 dark:border-slate-800">
                    @csrf
                    <textarea name="body" rows="2" required placeholder="Escribe un comentario o actualización..."
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs"></textarea>
                    <div class="flex items-center justify-between">
                        @if(auth()->user()->isAdmin() || auth()->user()->isRepresentative())
                            <label class="inline-flex items-center gap-2 text-xs text-slate-500">
                                <input type="checkbox" name="is_internal" value="1" class="rounded border-slate-300">
                                Nota interna (solo representantes y administradores)
                            </label>
                        @else
                            <span></span>
                        @endif
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] text-white text-xs font-semibold">Enviar comentario</button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- Columna lateral de gestión -->
    <div class="lg:col-span-4 space-y-6">
        @can('manageStatus', $report)
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                <h3 class="text-sm font-bold">Actualizar estado y prioridad</h3>
                <form method="POST" action="{{ route('reports.status.update', $report) }}" x-data="{ status: '{{ $report->status->value }}' }" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-semibold mb-1">Nuevo estado</label>
                        <select name="status" x-model="status" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Prioridad</label>
                        <select name="priority" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                            @foreach($priorities as $priority)
                                <option value="{{ $priority->value }}" @selected($report->priority === $priority)>{{ $priority->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Observaciones de seguimiento *</label>
                        <textarea name="observations" rows="3" required placeholder="Detalla el motivo del cambio o acciones tomadas..."
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs"></textarea>
                    </div>

                    <div x-show="status === 'resuelto'" x-cloak class="p-3 rounded-xl bg-green-50 dark:bg-green-950/40 border border-green-200 dark:border-green-800">
                        <label class="flex items-start gap-2 text-xs text-green-800 dark:text-green-300">
                            <input type="checkbox" name="confirm_resolution" value="1" class="mt-0.5 rounded border-green-400 text-[#16A34A]">
                            <span>Confirmo que el problema comunitario fue verificado y resuelto efectivamente.</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold">
                        Guardar actualización
                    </button>
                </form>
            </div>
        @endcan

        @can('assignEntity', $report)
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                <h3 class="text-sm font-bold">Registrar gestión ante entidad</h3>
                <p class="text-[11px] text-slate-500">Registra manualmente la remisión o gestión realizada ante la entidad responsable.</p>
                <form method="POST" action="{{ route('reports.assign-entity', $report) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold mb-1">Entidad responsable *</label>
                        <select name="responsible_entity_id" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                            <option value="">Selecciona una entidad</option>
                            @foreach($entities as $entity)
                                <option value="{{ $entity->id }}" @selected($report->responsible_entity_id == $entity->id)>{{ $entity->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Canal de gestión</label>
                        <input name="management_channel" type="text" placeholder="Ej. Oficio, correo, ventanilla"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">N.º de oficio / trámite (opcional)</label>
                        <input name="reference_document" type="text" placeholder="Ej. OF-2027-014"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Detalle de la gestión *</label>
                        <textarea name="management_notes" rows="3" required placeholder="Describe la gestión realizada..."
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-bold">
                        Registrar gestión
                    </button>
                </form>
            </div>
        @endcan

        @if($report->latitude && $report->longitude)
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 space-y-2">
                <h3 class="text-xs font-bold">Ubicación registrada</h3>
                <div id="report-detail-map" class="w-full h-52 rounded-xl"></div>
            </div>
        @endif
    </div>
</div>
@endsection

@if($report->latitude && $report->longitude)
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const lat = {{ (float) $report->latitude }};
        const lng = {{ (float) $report->longitude }};
        const map = L.map('report-detail-map').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup(@json($report->code)).openPopup();
    });
    </script>
    @endpush
@endif
