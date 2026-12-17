<!DOCTYPE html>
<html lang="es" x-data="{
    darkMode: localStorage.getItem('comunitech_dark') === 'true',
    sidebarOpen: false,
    loading: false
}" x-init="$watch('darkMode', val => { localStorage.setItem('comunitech_dark', val); document.documentElement.classList.toggle('dark', val); }); document.documentElement.classList.toggle('dark', darkMode);">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel — ComuniTech')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] dark:bg-[#0F172A] dark:text-slate-100 antialiased min-h-screen transition-colors duration-200">
    <!-- Indicador global de carga -->
    <div x-show="loading" x-cloak class="fixed inset-0 z-50 bg-slate-950/40 backdrop-blur-xs flex items-center justify-center">
        <div class="bg-white dark:bg-slate-900 rounded-2xl px-6 py-4 shadow-xl border border-slate-200 dark:border-slate-800 flex items-center gap-3">
            <svg class="animate-spin h-5 w-5 text-[#2563EB]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            <span class="text-sm font-semibold">Procesando solicitud...</span>
        </div>
    </div>

    <div class="min-h-screen flex">
        <!-- Overlay móvil -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 z-30 bg-slate-950/50 lg:hidden"></div>

        <!-- Menú lateral desplegable -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed lg:sticky top-0 left-0 z-40 h-screen w-68 bg-[#0F172A] text-slate-200 flex flex-col border-r border-slate-800 transition-transform duration-200 shrink-0">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('home') }}" class="flex items-center">
                    <x-logo size="sm" :light="true" />
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="px-4 py-3 border-b border-slate-800/80">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#2563EB]/20 border border-[#2563EB]/40 flex items-center justify-center text-sm font-bold text-[#DBEAFE]">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-blue-300 truncate">{{ auth()->user()->primaryRoleDisplay() }}</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    Panel principal
                </a>

                <a href="{{ route('reports.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('reports.index') || request()->routeIs('reports.show') || request()->routeIs('reports.edit') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                    {{ auth()->user()->isCitizen() ? 'Mis reportes' : 'Gestión de reportes' }}
                </a>

                <a href="{{ route('reports.create') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('reports.create') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    Reportar problema
                </a>

                <a href="{{ route('public.map') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                    Mapa comunitario
                </a>

                <a href="{{ route('announcements.public') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors text-slate-300 hover:bg-slate-800 hover:text-white">
                    <i data-lucide="megaphone" class="w-4 h-4"></i>
                    Avisos comunitarios
                </a>

                @if(auth()->user()->isRepresentative() || auth()->user()->isAdmin())
                    <div class="pt-4 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Gestión comunitaria</div>
                    <a href="{{ route('announcements.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('announcements.*') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="newspaper" class="w-4 h-4"></i>
                        Administrar avisos
                    </a>
                    <a href="{{ route('exports.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('exports.*') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                        Informes PDF / Excel
                    </a>
                @endif

                @if(auth()->user()->isAdmin())
                    <div class="pt-4 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Administración</div>
                    <a href="{{ route('admin.users.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        Usuarios y roles
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="tags" class="w-4 h-4"></i>
                        Categorías
                    </a>
                    <a href="{{ route('admin.sectors.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.sectors.*') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="compass" class="w-4 h-4"></i>
                        Sectores de Calderón
                    </a>
                    <a href="{{ route('admin.entities.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.entities.*') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                        Entidades responsables
                    </a>
                    <a href="{{ route('admin.audit.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.audit.*') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        Auditoría
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-[#2563EB] text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        Configuración
                    </a>
                @endif
            </nav>

            <div class="p-3 border-t border-slate-800 space-y-1 text-sm">
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                    <i data-lucide="user-cog" class="w-4 h-4"></i>
                    Mi perfil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-red-300 hover:bg-red-950/50 hover:text-red-200 transition-colors">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        <!-- Contenido principal -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-20 h-16 bg-white/95 dark:bg-[#0F172A]/95 backdrop-blur border-b border-slate-200 dark:border-slate-800 px-4 sm:px-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" type="button" class="lg:hidden p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-[#0F172A] dark:text-white truncate">
                        @yield('page_title', 'Panel de Control')
                    </h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Campana de notificaciones -->
                    @php
                        $unreadCount = auth()->user()->unreadNotifications()->count();
                        $recentNotifications = auth()->user()->notifications()->latest()->take(5)->get();
                    @endphp
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" type="button" aria-label="Notificaciones"
                            class="relative p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                            <i data-lucide="bell" class="w-5 h-5"></i>
                            @if($unreadCount > 0)
                                <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#2563EB] text-white text-[10px] font-bold flex items-center justify-center">
                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <div x-show="open" @click.away="open = false" x-cloak
                            class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 overflow-hidden z-50">
                            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                                <span class="text-sm font-bold">Notificaciones</span>
                                @if($unreadCount > 0)
                                    <form method="POST" action="{{ route('notifications.read-all') }}">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold text-[#2563EB] hover:underline">Marcar leídas</button>
                                    </form>
                                @endif
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800">
                                @forelse($recentNotifications as $notif)
                                    <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors {{ is_null($notif->read_at) ? 'bg-blue-50/50 dark:bg-blue-950/20' : '' }}">
                                            <p class="text-xs font-bold text-[#0F172A] dark:text-white">{{ $notif->data['title'] ?? 'Notificación' }}</p>
                                            <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5 line-clamp-2">{{ $notif->data['message'] ?? '' }}</p>
                                            <p class="text-[11px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                        </button>
                                    </form>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-slate-500">No tienes notificaciones recientes.</div>
                                @endforelse
                            </div>
                            <a href="{{ route('notifications.index') }}" class="block text-center py-2.5 text-xs font-semibold text-[#2563EB] border-t border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800">
                                Ver todas las notificaciones
                            </a>
                        </div>
                    </div>

                    <!-- Toggle modo oscuro -->
                    <button @click="darkMode = !darkMode" type="button" aria-label="Cambiar tema"
                        class="p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <i data-lucide="moon" class="w-5 h-5" x-show="!darkMode"></i>
                        <i data-lucide="sun" class="w-5 h-5" x-show="darkMode" x-cloak></i>
                    </button>

                    <a href="{{ route('reports.create') }}"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition-colors">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Nuevo reporte
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
                @if(session('success'))
                    <div class="rounded-xl bg-green-50 dark:bg-green-950/50 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-800 dark:text-green-300 flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-[#16A34A]"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-800 dark:text-red-300">
                        <div class="flex items-center gap-2 font-semibold mb-1">
                            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                            <span>Por favor verifica la información ingresada:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
