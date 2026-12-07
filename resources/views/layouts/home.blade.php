<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('img/ministerio.jpeg') }}">
    <title>Inj - Gerencia de Proyectos</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Estilos personalizados para el scroll del sidebar */
        .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: #4B5563 #1F2937;
        }
        
        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #1F2937;
            border-radius: 3px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: #4B5563;
            border-radius: 3px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background-color: #6B7280;
        }
        
        /* Mejoras para la visibilidad del scroll */
        .sidebar-scroll-container {
            position: relative;
            flex: 1;
            overflow-y: auto;
        }
        
        /* Sombra en la parte superior e inferior para indicar más contenido */
        .sidebar-scroll-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 10px;
            background: linear-gradient(to bottom, rgba(31, 41, 55, 0.9), transparent);
            pointer-events: none;
            z-index: 10;
        }
        
        .sidebar-scroll-container::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 10px;
            background: linear-gradient(to top, rgba(31, 41, 55, 0.9), transparent);
            pointer-events: none;
            z-index: 10;
        }
        
        /* Clase para mantener la página estática */
        .page-static {
            height: 100vh;
            overflow: hidden;
        }
        
        /* Sidebar fijo con altura completa */
        .sidebar-fixed {
            position: fixed;
            left: 0;
            top: 64px;
            bottom: 0;
            height: calc(100vh - 64px);
        }
        
        /* Contenido principal SIN scroll */
        .main-content {
            margin-left: 16rem;
            height: calc(100vh - 64px);
            overflow-y: auto;
        }
    </style>
</head>

<body class="bg-gray-900 page-static">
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
                        <h1 class="text-2xl font-sans italic text-white"><a href="{{ url('/') }}">Mapa Productivo de Venezuela</a></h1>
                    </div>

                    <!-- Botones de navegación a la derecha -->
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:pr-4">
                        <div class="hidden sm:flex items-center space-x-3">
                            @can('ver tarea')
                            <a href="{{ url('mapa') }}" class="relative px-4 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-white/10 hover:text-white transition-colors duration-200 focus:outline-2 focus:outline-offset-2 focus:outline-blue-500">
                                Tarea
                            </a>
                            @endcan

                            @can('ver produccion')
                            <div class="relative" id="programas-dropdown">
                                <button onclick="toggleDropdown()" class="flex items-center space-x-1 relative px-4 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-white/10 hover:text-white transition-colors duration-200 focus:outline-2 focus:outline-offset-2 focus:outline-blue-500">
                                    <span>Programas</span>
                                    <svg class="w-4 h-4 transition-transform duration-200" id="dropdown-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                
                                <div id="dropdown-menu" class="hidden absolute right-0 mt-2 w-56 bg-gray-800 rounded-md shadow-lg py-1 border border-gray-700">
                                    <a href="{{ url('produccion') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                                        Producción
                                    </a>
                                    <a href="{{ url('chamba') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                                        Prácticas Profesionales
                                    </a>
                                    <a href="{{ url('certificate') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                                        Certificate
                                    </a>
                                    <a href="{{ url('emprender') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                                        Emprender juntos
                                    </a>
                                    <a href="{{ url('oficio') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                                        Oficios y Trabajos
                                    </a>
                                </div>
                            </div>
                            @endcan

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

    <!-- Contenedor principal -->
    <div class="flex pt-16 h-screen">
        
        <!-- Sidebar fijo con scroll interno -->
        <aside class="w-64 bg-gray-900 text-gray-300 shadow-xl flex-shrink-0 flex flex-col sidebar-fixed">
            <!-- Sidebar Header -->
            <div class="p-6 border-b border-gray-700">
                <h2 class="text-xl font-bold text-white">Estados de Venezuela</h2>
                <p class="text-sm text-gray-400 mt-1">Seleccione el estado de cumplimiento</p>
            </div>

            <!-- States List with Accordions -->
            <div class="sidebar-scroll-container flex-1">
                <div class="sidebar-scroll overflow-y-auto h-full">
                    <!-- Amazonas -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Amazonas</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-Z" data-state="VE-Z" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-Z-no" data-state="VE-Z" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-Z-media" data-state="VE-Z" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Anzoátegui -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Anzoátegui</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-B" data-state="VE-B" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-B-no" data-state="VE-B" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-B-media" data-state="VE-B" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Apure -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Apure</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-C" data-state="VE-C" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-C-no" data-state="VE-C" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-C-media" data-state="VE-C" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Aragua -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Aragua</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-D" data-state="VE-D" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-D-no" data-state="VE-D" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-D-media" data-state="VE-D" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Barinas -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Barinas</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-E" data-state="VE-E" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-E-no" data-state="VE-E" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-E-media" data-state="VE-E" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Bolívar -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Bolívar</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-F" data-state="VE-F" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-F-no" data-state="VE-F" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-F-media" data-state="VE-F" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Carabobo -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Carabobo</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-G" data-state="VE-G" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-G-no" data-state="VE-G" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-G-media" data-state="VE-G" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Cojedes -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Cojedes</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-H" data-state="VE-H" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-H-no" data-state="VE-H" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-H-media" data-state="VE-H" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Delta Amacuro -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Delta Amacuro</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-Y" data-state="VE-Y" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-Y-no" data-state="VE-Y" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-Y-media" data-state="VE-Y" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Distrito Capital -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Distrito Capital</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-A" data-state="VE-A" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-A-no" data-state="VE-A" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-A-media" data-state="VE-A" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Esequibo -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Esequibo</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-ZA" data-state="VE-ZA" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-ZA-no" data-state="VE-ZA" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-ZA-media" data-state="VE-ZA" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Falcón -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Falcón</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-I" data-state="VE-I" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-I-no" data-state="VE-I" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-I-media" data-state="VE-I" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Guárico -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Guárico</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-J" data-state="VE-J" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-J-no" data-state="VE-J" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-J-media" data-state="VE-J" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Lara -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Lara</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-K" data-state="VE-K" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-K-no" data-state="VE-K" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-K-media" data-state="VE-K" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Mérida -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Mérida</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-L" data-state="VE-L" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-L-no" data-state="VE-L" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-L-media" data-state="VE-L" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Miranda -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Miranda</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-M" data-state="VE-M" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-M-no" data-state="VE-M" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-M-media" data-state="VE-M" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Monagas -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Monagas</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-N" data-state="VE-N" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-N-no" data-state="VE-N" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-N-media" data-state="VE-N" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Nueva Esparta -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Nueva Esparta</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-O" data-state="VE-O" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-O-no" data-state="VE-O" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-O-media" data-state="VE-O" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Portuguesa -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Portuguesa</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-P" data-state="VE-P" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-P-no" data-state="VE-P" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-P-media" data-state="VE-P" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Sucre -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Sucre</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-R" data-state="VE-R" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-R-no" data-state="VE-R" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-R-media" data-state="VE-R" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Táchira -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Táchira</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-S" data-state="VE-S" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-S-no" data-state="VE-S" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-S-media" data-state="VE-S" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Trujillo -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Trujillo</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-T" data-state="VE-T" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-T-no" data-state="VE-T" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-T-media" data-state="VE-T" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- La Guaira -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">La Guaira</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-X" data-state="VE-X" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-X-no" data-state="VE-X" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-X-media" data-state="VE-X" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Yaracuy -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Yaracuy</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-U" data-state="VE-U" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-U-no" data-state="VE-U" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-U-media" data-state="VE-U" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>

                    <!-- Zulia -->
                    <div class="border-b border-gray-700">
                        <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                            <span class="font-medium">Zulia</span>
                            <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="accordion-content hidden px-4 pb-3 space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-V" data-state="VE-V" data-status="cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-green-500 peer-checked:border-green-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-V-no" data-state="VE-V" data-status="no-cumplio">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-red-500 peer-checked:border-red-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">No Cumplió</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <div class="relative">
                                    <input type="checkbox" class="peer sr-only checkbox-state" id="checkbox-VE-V-media" data-state="VE-V" data-status="media">
                                    <div class="w-5 h-5 bg-gray-700 rounded border border-gray-600 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-all duration-200 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-sm group-hover:text-white transition-colors">Cumplió a Media</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        @yield('content')
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Acordeones
    const accordionToggles = document.querySelectorAll('.accordion-toggle');
    
    accordionToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const content = this.nextElementSibling;
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            const icon = this.querySelector('svg');
            
            content.classList.toggle('hidden');
            this.setAttribute('aria-expanded', !isExpanded);
            icon.classList.toggle('rotate-180');
        });
    });

    // Manejo de checkboxes (solo uno por grupo)
    const checkboxes = document.querySelectorAll('.checkbox-state');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const group = this.closest('.accordion-content');
            const allCheckboxes = group.querySelectorAll('.checkbox-state');
            
            if (this.checked) {
                allCheckboxes.forEach(otherCheckbox => {
                    if (otherCheckbox !== this) {
                        otherCheckbox.checked = false;
                    }
                });
            }
        });
    });

    // Inicializar sistema del mapa
    initMapColorSystem();
});

// ============================================
// SISTEMA DE COLORES PARA EL MAPA CON MYSQL
// ============================================

async function initMapColorSystem() {
    console.log('🚀 Inicializando sistema de mapa...');
    await cargarTodosEstadosDesdeServidor();
    setupCheckboxListeners();
}

async function updateMapColor(checkbox) {
    const stateId = checkbox.getAttribute('data-state');
    const status = checkbox.getAttribute('data-status');
    
    const mapElement = document.getElementById(stateId);
    if (!mapElement) return;
    
    switch(status) {
        case 'cumplio':
            mapElement.style.fill = '#10B981';
            break;
        case 'no-cumplio':
            mapElement.style.fill = '#EF4444';
            break;
        case 'media':
            mapElement.style.fill = '#F59E0B';
            break;
        default:
            mapElement.style.fill = '#374151';
    }
}

// Función para guardar estado en MySQL - MEJORADA
async function saveToServer(stateId, status) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    
    console.log('💾 Guardando:', { state_id: stateId, status: status });
    
    try {
        const response = await fetch('{{ route("tarea.guardarEstado") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                state_id: stateId,
                status: status
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            console.log('✅ Guardado exitoso:', data);
            Swal.fire({
                icon: 'success',
                title: '¡Guardado!',
                text: 'Estado actualizado correctamente',
                background: '#1f2937',
                color: '#fff',
                confirmButtonColor: '#10B981',
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
            return true;
        } else {
            throw new Error(data.message || 'Error desconocido');
        }
        
    } catch (error) {
        console.error('❌ Error saveToServer:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error al Guardar',
            text: error.message || 'Error al guardar en la base de datos',
            background: '#1f2937',
            color: '#fff',
            confirmButtonColor: '#EF4444'
        });
        return false;
    }
}

async function cargarTodosEstadosDesdeServidor() {
    console.log('🔄 Cargando estados del servidor...');
    
    try {
        const response = await fetch('{{ route("tarea.obtenerTodosEstados") }}', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Cache-Control': 'no-cache'
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        
        const data = await response.json();
        console.log('📊 Datos servidor:', data);
        
        if (data.success && data.tareas && data.tareas.length > 0) {
            // Resetear todo primero
            document.querySelectorAll('[id^="VE-"]').forEach(el => {
                el.style.fill = '#374151';
            });
            document.querySelectorAll('.checkbox-state').forEach(cb => {
                cb.checked = false;
            });
            
            // Aplicar estados
            for (const tarea of data.tareas) {
                console.log(`🎨 ${tarea.estado_id}: ${tarea.status}`);
                await aplicarEstadoUI(tarea.estado_id, tarea.status);
            }
            
            console.log('✅ Estados cargados correctamente');
            return true;
        } else {
            console.log('ℹ️ Sin datos guardados');
            return false;
        }
        
    } catch (error) {
        console.error('❌ Error cargar estados:', error);
        return false;
    }
}

async function aplicarEstadoUI(stateId, status) {
    const checkbox = document.querySelector(`.checkbox-state[data-state="${stateId}"][data-status="${status}"]`);
    if (checkbox) {
        checkbox.checked = true;
        updateMapColor(checkbox);
        
        // Desmarcar otros del mismo grupo
        const group = checkbox.closest('.accordion-content');
        if (group) {
            group.querySelectorAll('.checkbox-state').forEach(cb => {
                if (cb !== checkbox) cb.checked = false;
            });
        }
    }
}

function setupCheckboxListeners() {
    document.addEventListener('change', async function(e) {
        if (e.target.classList.contains('checkbox-state') && e.target.checked) {
            const stateId = e.target.getAttribute('data-state');
            const status = e.target.getAttribute('data-status');
            
            updateMapColor(e.target);
            await saveToServer(stateId, status);
        }
    });
}

// Resto de funciones sin cambios...
async function clearAllStates() {
    const result = await Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción limpiará todos los estados seleccionados",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, limpiar todo',
        cancelButtonText: 'Cancelar'
    });

    if (result.isConfirmed) {
        document.querySelectorAll('.checkbox-state').forEach(cb => cb.checked = false);
        document.querySelectorAll('[id^="VE-"]').forEach(el => el.style.fill = '#374151');
        Swal.fire('¡Limpiado!', 'Todos los estados han sido limpiados', 'success');
    }
}

function toggleDropdown() {
    const menu = document.getElementById('dropdown-menu');
    const arrow = document.getElementById('dropdown-arrow');
    menu.classList.toggle('hidden');
    arrow.classList.toggle('rotate-180');
}

document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('programas-dropdown');
    if (dropdown && !dropdown.contains(event.target)) {
        const menu = document.getElementById('dropdown-menu');
        const arrow = document.getElementById('dropdown-arrow');
        menu?.classList.add('hidden');
        arrow?.classList.remove('rotate-180');
    }
});

function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    if (mobileMenu) mobileMenu.classList.toggle('hidden');
}
</script>
</body>
</html>