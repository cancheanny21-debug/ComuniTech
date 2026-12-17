@extends('layouts.app')

@section('page_title', 'Reportar problema comunitario')

@section('content')
<div class="max-w-4xl mx-auto">
    <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data"
        x-data="{
            selectedCategory: @js((string) old('category_id', '')),
            emergencyIds: @js($categories->where('has_emergency_notice', true)->pluck('id')->map(fn($id) => (string)$id)->values()),
            lat: @js((string) old('latitude', '-0.0985')),
            lng: @js((string) old('longitude', '-78.4231'))
        }"
        @submit="loading = true"
        class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 space-y-6">
        @csrf

        <div>
            <h2 class="text-lg font-extrabold">Nuevo reporte comunitario en Calderón</h2>
            <p class="text-xs text-slate-500 mt-1">Completa los datos para generar tu código de seguimiento único (ej. CT-{{ date('Y') }}-00001).</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="category_id" class="block text-xs font-semibold mb-1.5">Categoría del problema *</label>
                <select id="category_id" name="category_id" x-model="selectedCategory" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                    <option value="">Selecciona una categoría</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="sector_id" class="block text-xs font-semibold mb-1.5">Sector o barrio de Calderón *</label>
                <select id="sector_id" name="sector_id" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                    <option value="">Selecciona el sector</option>
                    @foreach($sectors as $sector)
                        <option value="{{ $sector->id }}" @selected(old('sector_id') == $sector->id)>{{ $sector->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Advertencia de Seguridad Comunitaria -->
        <div x-show="emergencyIds.includes(selectedCategory)" x-cloak
            class="rounded-2xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 p-4 text-xs text-red-800 dark:text-red-300 flex items-start gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600 shrink-0 mt-0.5"></i>
            <div>
                <p class="font-bold">Advertencia sobre servicios de emergencia</p>
                <p class="mt-1">{{ $emergencyDisclaimer ?? 'ComuniTech no sustituye los servicios oficiales de emergencia. Ante emergencias reales llama al ECU 911.' }}</p>
            </div>
        </div>

        <div>
            <label for="title" class="block text-xs font-semibold mb-1.5">Título breve del problema *</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" required
                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm"
                placeholder="Ej. Fuga de agua en tubería de la calle principal">
        </div>

        <div>
            <label for="description" class="block text-xs font-semibold mb-1.5">Descripción detallada *</label>
            <textarea id="description" name="description" rows="4" required
                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm"
                placeholder="Describe qué ocurre, desde cuándo y cómo afecta a la comunidad...">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="address_reference" class="block text-xs font-semibold mb-1.5">Dirección o referencia cercana *</label>
                <input id="address_reference" name="address_reference" type="text" value="{{ old('address_reference') }}" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm"
                    placeholder="Ej. Av. Giovanni Calles frente a la escuela">
            </div>

            <div>
                <label for="priority" class="block text-xs font-semibold mb-1.5">Nivel de prioridad percibido</label>
                <select id="priority" name="priority"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm">
                    @foreach($priorities as $priority)
                        <option value="{{ $priority->value }}" @selected(old('priority', 'media') == $priority->value)>{{ $priority->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Mapa interactivo Leaflet -->
        <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label class="text-xs font-semibold">Ubicación geográfica en Calderón (haz clic en el mapa o arrastra el marcador)</label>
                <button type="button" id="btn-geolocate"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#DBEAFE] text-[#2563EB] text-xs font-semibold hover:bg-blue-200 transition-colors">
                    <i data-lucide="crosshair" class="w-3.5 h-3.5"></i>
                    Usar mi ubicación actual
                </button>
            </div>
            <div id="report-picker-map" class="w-full h-64 rounded-2xl border border-slate-200 dark:border-slate-700"></div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] text-slate-500 mb-1">Latitud</label>
                    <input id="latitude" name="latitude" type="text" x-model="lat" readonly
                        class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-500 mb-1">Longitud</label>
                    <input id="longitude" name="longitude" type="text" x-model="lng" readonly
                        class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-xs font-mono">
                </div>
            </div>
        </div>

        <!-- Evidencias fotográficas -->
        <div>
            <label for="images" class="block text-xs font-semibold mb-1.5">Fotografías como evidencia (opcional, máx. 4 imágenes JPG/PNG/WEBP)</label>
            <input id="images" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp"
                class="w-full rounded-xl border border-dashed border-slate-300 dark:border-slate-700 p-3 text-xs">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
            <label class="flex items-start gap-2.5 text-xs text-slate-600 dark:text-slate-300">
                <input type="checkbox" name="is_public" value="1" checked class="mt-0.5 rounded border-slate-300 text-[#2563EB]">
                <span>Mostrar este reporte en el listado público comunitario (sin exponer mi nombre ni datos personales).</span>
            </label>
            <label class="flex items-start gap-2.5 text-xs text-slate-600 dark:text-slate-300">
                <input type="checkbox" name="show_exact_location" value="1" class="mt-0.5 rounded border-slate-300 text-[#2563EB]">
                <span>Permitir mostrar la dirección exacta públicamente (recomendado dejar desmarcado para ubicaciones privadas).</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-3">
            <a href="{{ route('reports.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold">Cancelar</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-sm">
                Registrar reporte
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const initialLat = parseFloat(latInput.value) || -0.0985;
    const initialLng = parseFloat(lngInput.value) || -78.4231;

    const map = L.map('report-picker-map').setView([initialLat, initialLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

    const updateCoords = (lat, lng) => {
        latInput.value = lat.toFixed(7);
        lngInput.value = lng.toFixed(7);
        latInput.dispatchEvent(new Event('input'));
        lngInput.dispatchEvent(new Event('input'));
    };

    marker.on('dragend', (e) => {
        const pos = e.target.getLatLng();
        updateCoords(pos.lat, pos.lng);
    });

    map.on('click', (e) => {
        marker.setLatLng(e.latlng);
        updateCoords(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById('btn-geolocate').addEventListener('click', () => {
        if (!navigator.geolocation) {
            alert('Tu navegador no soporta geolocalización.');
            return;
        }
        if (!confirm('¿Autorizas a ComuniTech acceder a la ubicación aproximada de tu dispositivo para ubicar el problema en el mapa?')) {
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const { latitude, longitude } = position.coords;
                map.setView([latitude, longitude], 16);
                marker.setLatLng([latitude, longitude]);
                updateCoords(latitude, longitude);
            },
            () => alert('No se pudo obtener tu ubicación. Puedes marcar el punto manualmente en el mapa.')
        );
    });
});
</script>
@endpush
