<!DOCTYPE html>
<html lang="es" x-data="{ darkMode: localStorage.getItem('comunitech_dark') === 'true', mobileMenu: false }" x-init="$watch('darkMode', val => { localStorage.setItem('comunitech_dark', val); document.documentElement.classList.toggle('dark', val); }); document.documentElement.classList.toggle('dark', darkMode);">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ComuniTech — Tecnología para ayudar a la comunidad')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] dark:bg-[#0F172A] dark:text-slate-100 antialiased min-h-screen flex flex-col transition-colors duration-200">
    <!-- Barra de navegación superior -->
    <header class="sticky top-0 z-40 bg-white/95 dark:bg-[#0F172A]/95 backdrop-blur border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center">
                    <x-logo size="sm" :showSlogan="true" />
                </a>

                <nav class="hidden lg:flex items-center gap-4 xl:gap-6 text-[13px] font-medium text-slate-600 dark:text-slate-300 whitespace-nowrap">
                    <a href="{{ route('home') }}#inicio" class="hover:text-[#2563EB] transition-colors">Inicio</a>
                    <a href="{{ route('home') }}#nosotros" class="hover:text-[#2563EB] transition-colors">Nosotros</a>
                    <a href="{{ route('home') }}#servicios" class="hover:text-[#2563EB] transition-colors">Servicios</a>
                    <a href="{{ route('public.reports') }}" class="hover:text-[#2563EB] transition-colors {{ request()->routeIs('public.reports*') ? 'text-[#2563EB] font-semibold' : '' }}">Reportes públicos</a>
                    <a href="{{ route('announcements.public') }}" class="hover:text-[#2563EB] transition-colors {{ request()->routeIs('announcements.public*') ? 'text-[#2563EB] font-semibold' : '' }}">Avisos</a>
                    <a href="{{ route('public.map') }}" class="hover:text-[#2563EB] transition-colors {{ request()->routeIs('public.map') ? 'text-[#2563EB] font-semibold' : '' }}">Mapa</a>
                    <a href="{{ route('home') }}#contacto" class="hover:text-[#2563EB] transition-colors">Contacto</a>
                </nav>

                <div class="flex items-center gap-2 shrink-0">
                    <button @click="darkMode = !darkMode" type="button" aria-label="Cambiar tema"
                        class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800 transition-colors">
                        <i data-lucide="moon" class="w-4 h-4" x-show="!darkMode"></i>
                        <i data-lucide="sun" class="w-4 h-4" x-show="darkMode" x-cloak></i>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-semibold shadow-sm whitespace-nowrap transition-colors">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            Mi Panel
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="hidden sm:inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 whitespace-nowrap transition-colors">
                            Iniciar sesión
                        </a>
                        <a href="{{ route('register') }}"
                            class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-lg bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-semibold shadow-sm whitespace-nowrap transition-colors">
                            Registrarse
                        </a>
                    @endauth

                    <button @click="mobileMenu = !mobileMenu" type="button" class="lg:hidden p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <i data-lucide="menu" class="w-5 h-5" x-show="!mobileMenu"></i>
                        <i data-lucide="x" class="w-5 h-5" x-show="mobileMenu" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menú móvil -->
        <div x-show="mobileMenu" x-transition x-cloak class="lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#0F172A] px-4 py-4 space-y-2">
            <a href="{{ route('home') }}#inicio" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">Inicio</a>
            <a href="{{ route('home') }}#nosotros" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">Nosotros</a>
            <a href="{{ route('home') }}#servicios" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">Servicios comunitarios</a>
            <a href="{{ route('public.reports') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">Reportes públicos</a>
            <a href="{{ route('announcements.public') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">Avisos comunitarios</a>
            <a href="{{ route('public.map') }}" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">Mapa comunitario</a>
            <a href="{{ route('home') }}#contacto" @click="mobileMenu = false" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">Contacto</a>
            <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-[#2563EB] text-white text-sm font-semibold">Mi Panel</a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-sm font-semibold">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-[#2563EB] text-white text-sm font-semibold">Registrarse</a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-xl bg-green-50 dark:bg-green-950/50 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-800 dark:text-green-300 flex items-center gap-2">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-[#16A34A]"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Pie de página profesional -->
    <footer id="contacto" class="bg-[#0F172A] text-slate-300 border-t border-slate-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2 space-y-4">
                    <x-logo size="md" :showSlogan="true" :light="true" />
                    <p class="text-sm text-slate-400 max-w-md leading-relaxed">
                        Plataforma web de comunicación, gestión y seguimiento de problemas comunitarios en la parroquia de Calderón, Quito - Ecuador.
                    </p>
                    <div class="p-3.5 rounded-xl bg-red-950/40 border border-red-900/60 text-xs text-red-200 flex items-start gap-2.5">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-red-400 shrink-0 mt-0.5"></i>
                        <span><strong>Aviso importante:</strong> ComuniTech no sustituye los servicios oficiales de emergencia. Ante emergencias reales comuníquese de inmediato al <strong>ECU 911</strong>.</span>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Navegación</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Inicio</a></li>
                        <li><a href="{{ route('public.reports') }}" class="hover:text-white transition-colors">Reportes públicos</a></li>
                        <li><a href="{{ route('announcements.public') }}" class="hover:text-white transition-colors">Avisos comunitarios</a></li>
                        <li><a href="{{ route('public.map') }}" class="hover:text-white transition-colors">Mapa de Calderón</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Contacto comunitario</h3>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li class="flex items-center gap-2">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#2563EB]"></i>
                            <span>Parroquia Calderón, Quito - Ecuador</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="mail" class="w-4 h-4 text-[#2563EB]"></i>
                            <span>contacto@comunitech.ec</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="clock" class="w-4 h-4 text-[#2563EB]"></i>
                            <span>Atención digital 24/7</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} ComuniTech — Calderón, Ecuador. Proyecto académico desarrollado por Anny Liseth Canche Montaño (ISTAE).</p>
                <p>Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
