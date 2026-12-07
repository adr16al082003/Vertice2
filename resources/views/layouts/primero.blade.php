<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('img/ministerio.jpeg') }}">
    <title>Inj - Gerencia de Proyectos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.datatables.net/v/dt/dt-2.3.7/datatables.min.css" rel="stylesheet" integrity="sha384-wCnlGUpaekN+Mtc+qIoipdqIqe2dvC7hWyzVg8wajZ1sxKnVTbnyBd7pyx7JT0Su" crossorigin="anonymous">

    <!-- jQuery (necesario para DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    
    <!-- Font Awesome para iconos (opcional) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Vite - Esto carga tu app.js que ya incluye ApexCharts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <!-- Header fijo -->
    <header class="fixed top-0 left-0 right-0 z-50">
        <nav class="relative bg-gray-900 after:pointer-events-none after:absolute after:inset-x-0 after:bottom-0 after:h-px after:bg-white/10">
            <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                <div class="relative flex h-16 items-center">
                    <!-- Menú móvil (izquierda) -->
                    <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
                        <button type="button" onclick="toggleMobileMenu()" class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/10 hover:text-white focus:outline-2 focus:-outline-offset-1 focus:outline-blue-500">
                            <span class="absolute -inset-0.5"></span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6" id="menu-icon">
                                <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>

                    <!-- Contenedor centrado para el texto -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <h1 class="text-2xl font-sans italic text-white"><a href="{{URL('/')}}">Mapa Productivo de Venezuela </a></h1>
                    </div>

                    <!-- Botones de navegación a la derecha -->
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:pr-4">
                        <div class="hidden sm:flex items-center space-x-3">
                            <!-- Botón Tarea -->
                            <a href="{{ URL('mapa') }}" class="relative px-4 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-white/10 hover:text-white transition-colors duration-200 focus:outline-2 focus:outline-offset-2 focus:outline-blue-500">
                                <span class="absolute -inset-1.5"></span>
                                Tarea
                            </a>
                            
                            <!-- Dropdown Programas -->
                            <div class="relative" id="programas-dropdown">
                                <button onclick="toggleDropdown()" class="flex items-center space-x-1 relative px-4 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-white/10 hover:text-white transition-colors duration-200 focus:outline-2 focus:outline-offset-2 focus:outline-blue-500">
                                    <span>Programas</span>
                                    <svg class="w-4 h-4 transition-transform duration-200" id="dropdown-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                
                                <!-- Menú desplegable -->
                                <div id="dropdown-menu" class="hidden absolute right-0 mt-2 w-56 bg-gray-800 rounded-md shadow-lg py-1 border border-gray-700">
                                    <a href="{{ url('produccion') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                                        Manos al Campo
                                    </a>
                                    <a href="{{ url('chamba') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                                        Prácticas Profesionales
                                    </a>
                                    
                                    <a href="{{ url('emprender') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                                        Crear y Crecer 
                                    </a>
                                    <a href="{{ url('oficio') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                                        Ocupaciones emergentes
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Botón de Cerrar Sesión con nombre de usuario -->
                            @auth
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="flex items-center space-x-2 px-4 py-2 text-sm font-medium text-gray-300 bg-gray-800/50 rounded-md hover:bg-red-600/20 hover:text-red-400 hover:border-red-500/50 transition-all duration-200 focus:outline-2 focus:outline-offset-2 focus:outline-red-500 border border-gray-700">
                                    <span>{{ Auth::user()->name }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <div class="mt-20 flex justify-center px-4">
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl md:rounded-full shadow-xl border border-gray-200/50 p-2 flex flex-wrap justify-center gap-2 max-w-7xl">
            
            <a href="{{ url('admin') }}">
                <button class="group relative px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 ease-out bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-md hover:shadow-blue-500/30 hover:scale-105 flex items-center gap-2 overflow-hidden">
                    <span class="absolute inset-0 bg-gradient-to-r from-blue-600 to-blue-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    <svg class="w-4 h-4 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span class="relative z-10">Usuarios</span>
                </button>
            </a>

            <a href="{{ url('adminPr') }}">
                <button class="group relative px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 ease-out bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-md hover:shadow-emerald-500/30 hover:scale-105 flex items-center gap-2 overflow-hidden">
                    <span class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-green-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    <svg class="w-4 h-4 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <span class="relative z-10">Manos al Campo</span>
                </button>
            </a>

            

            <a href="{{ url('adminCh') }}">
                <button class="group relative px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 ease-out bg-gradient-to-r from-orange-500 to-red-600 text-white shadow-md hover:shadow-orange-500/30 hover:scale-105 flex items-center gap-2 overflow-hidden">
                    <span class="absolute inset-0 bg-gradient-to-r from-orange-600 to-red-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    <svg class="w-4 h-4 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="relative z-10">Practicas Profesionales</span>
                </button>
            </a>

            <a href="{{ url('adminEm') }}">
                <button class="group relative px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 ease-out bg-gradient-to-r from-cyan-500 to-blue-600 text-white shadow-md hover:shadow-cyan-500/30 hover:scale-105 flex items-center gap-2 overflow-hidden">
                    <span class="absolute inset-0 bg-gradient-to-r from-cyan-600 to-blue-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    <svg class="w-4 h-4 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="relative z-10">Crear y Crecer</span>
                </button>
            </a>

            <a href="{{ url('adminOf') }}">
                <button class="group relative px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 ease-out bg-gradient-to-r from-pink-500 to-rose-600 text-white shadow-md hover:shadow-pink-500/30 hover:scale-105 flex items-center gap-2 overflow-hidden">
                    <span class="absolute inset-0 bg-gradient-to-r from-pink-600 to-rose-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    <svg class="w-4 h-4 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span class="relative z-10">Ocupaciones Emergentes</span>
                </button>
            </a>

            <a href="{{ route('adminGe.index') }}">
    <button class="group relative px-6 py-3 rounded-full text-sm font-semibold transition-all duration-300 ease-out bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-md hover:shadow-blue-600/30 hover:scale-105 flex items-center gap-2 overflow-hidden">
        <span class="absolute inset-0 bg-gradient-to-r from-blue-700 to-blue-900 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
        <svg class="w-4 h-4 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <span class="relative z-10">Gerencia de Proyectos</span>
    </button>
</a>

            <a href="{{ url('reportes') }}">
                <button class="group relative px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 ease-out bg-gradient-to-r from-purple-500 to-pink-600 text-white shadow-md hover:shadow-purple-500/30 hover:scale-105 flex items-center gap-2 overflow-hidden">
                    <span class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    <svg class="w-4 h-4 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="relative z-10">Reporte</span>
                </button>
            </a>

            <a href="{{ route('reporteInj.index') }}">
    <button class="group relative px-6 py-3 rounded-full text-sm font-semibold transition-all duration-300 ease-out bg-gradient-to-r from-yellow-500 to-orange-600 text-white shadow-md hover:shadow-yellow-500/30 hover:scale-105 flex items-center gap-2 overflow-hidden">
        <span class="absolute inset-0 bg-gradient-to-r from-yellow-600 to-orange-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
        <svg class="w-4 h-4 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <span class="relative z-10">Reporte de la Gerencia</span>
    </button>
</a>

        </div>
    </div>

    <!-- Contenido principal con padding-top para compensar el header fijo -->
    <main class="pt-8 min-h-screen">
        @yield('content')
    </main>

    {{-- Scripts adicionales --}}
    <script src="https://cdn.datatables.net/v/dt/dt-2.3.7/datatables.min.js" integrity="sha384-aQ8I1X2x8U0AR8D7C4Ah0OvZlwMslQdN5YDAQBA56jXrrhcECijs/i7H+5DDrlV1" crossorigin="anonymous"></script>
    
    {{-- ELIMINÉ ESTAS LÍNEAS DUPLICADAS QUE CAUSABAN CONFLICTOS --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.49.0/apexcharts.min.js"></script> --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script> --}}
    
    {{-- Esto es crucial para que el @push('scripts') funcione --}}
    @stack('scripts')

    <script>
        //dropdown header
        function toggleDropdown() {
            const menu = document.getElementById('dropdown-menu');
            const arrow = document.getElementById('dropdown-arrow');
            
            // Cerrar otros dropdowns si los hay
            const otherMenus = document.querySelectorAll('#dropdown-menu');
            otherMenus.forEach(item => {
                if (item !== menu && !item.classList.contains('hidden')) {
                    item.classList.add('hidden');
                }
            });
            
            // Toggle del menú actual
            menu.classList.toggle('hidden');
            
            // Rotar flecha
            arrow.classList.toggle('rotate-180');
        }

        // Cerrar dropdown al hacer clic fuera
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('programas-dropdown');
            const menu = document.getElementById('dropdown-menu');
            const arrow = document.getElementById('dropdown-arrow');
            
            if (!dropdown.contains(event.target) && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }
        });
    </script>
</body>
</html>