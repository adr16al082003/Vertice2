<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('img/ministerio.jpeg') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inj - Gerencia de Proyectos</title>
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
            top: 64px; /* Para compensar el header */
            bottom: 0;
            height: calc(100vh - 64px);
        }
        
        /* Contenido principal SIN scroll */
        .main-content {
            margin-left: 16rem; /* 64 * 0.25rem = 16rem (ancho del sidebar) */
            height: calc(100vh - 64px);
            overflow-y: auto; /* QUITADO el scroll */
        }

/* Divisiones más oscuras para los estados en el mapa */
.mapsvg-region {
    stroke: #4B5563 !important; /* Color más oscuro para divisiones */
    stroke-width: 1.5px !important;
    transition: all 0.2s ease;
}

/* Mejora para el tooltip del mapa - más grande y legible */
/* Mejora para el tooltip del mapa - más grande y legible con scroll */
#map-tooltip {
    min-width: 320px;
    max-width: 500px;
    width: auto;
    padding: 16px 20px;
    font-size: 14px;
    line-height: 1.6;
    background: rgba(31, 41, 55, 0.98);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.5);
    pointer-events: auto; /* Cambiado a auto para permitir interacción */
    z-index: 9999;
    position: fixed;
    transform: translateX(-50%);
    max-height: 80vh;
    overflow-y: auto;
}

/* Mantener el tooltip visible cuando se hace hover sobre él */
#map-tooltip:hover {
    display: block;
}

.map-tooltip-title {
    font-size: 20px;
    font-weight: 800;
    color: #60a5fa;
    margin-bottom: 8px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    padding-bottom: 6px;
    letter-spacing: 0.5px;
}

.map-tooltip-produccion {
    margin: 12px 0 8px 0;
    padding: 8px 10px;
    background: rgba(59, 130, 246, 0.2);
    border-left: 4px solid #3b82f6;
    border-radius: 0 6px 6px 0;
}

.map-tooltip-produccion span {
    font-weight: 700;
    color: #93c5fd;
    display: block;
    margin-bottom: 5px;
    font-size: 18px;
}

.map-tooltip-produccion-items {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.produccion-tag {
    background: rgba(59, 130, 246, 0.3);
    color: white;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 15px;
    font-weight: 500;
    border: 1px solid rgba(255, 255, 255, 0.1);
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.produccion-tag::before {
    content: "•";
    color: #60a5fa;
    font-size: 18px;
    margin-right: 2px;
}

.map-tooltip-desc {
    margin: 12px 0;
    padding: 8px 10px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 6px;
    color: #e5e7eb;
    font-size: 16px;
    border-left: 4px solid #10b981;
}

.map-tooltip-task {
    margin: 12px 0 5px 0;
    padding: 8px 10px;
    background: rgba(239, 68, 68, 0.1);
    border-left: 4px solid #ef4444;
    border-radius: 0 6px 6px 0;
    color: #fecaca;
    font-size: 16px;
    font-weight: 500;
}

.map-tooltip-task strong {
    color: #f87171;
    font-weight: 700;
    margin-right: 5px;
}

/* Estilo para cuando no hay datos */
.map-tooltip-empty {
    padding: 12px;
    text-align: center;
    color: #9ca3af;
    font-style: italic;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 8px;
    margin: 10px 0;
}

/** ropdown header */
.rotate-180 {
    transform: rotate(180deg);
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
                        <h1 class="text-2xl font-sans italic text-white"><a href="{{URL('/')}}">Mapa Productivo de Venezuela </a></h1>
                    </div>

                    <!-- Botones de navegación a la derecha -->
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:pr-4">
                        <div class="hidden sm:flex items-center space-x-3">
                        @can('ver tarea')
                            <!-- Botón Tarea -->
                            <a href={{ URL('mapa') }} class="relative px-4 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-white/10 hover:text-white transition-colors duration-200 focus:outline-2 focus:outline-offset-2 focus:outline-blue-500">
                                <span class="absolute -inset-1.5"></span>
                                Tarea
                            </a>
                            @endcan

                            @can('ver produccion')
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
                                    Ocupaciones Emergentes
                                </a>
                            </div>
                        </div>
                            @endcan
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

  
    <!-- Contenedor principal -->
    <div class="flex pt-16 h-screen"> <!-- pt-16 para compensar el header fijo -->
        
    <!-- Sidebar fijo con scroll interno -->
<aside class="w-64 bg-gray-900 text-gray-300 shadow-xl flex-shrink-0 flex flex-col sidebar-fixed">
    <!-- Sidebar Header -->
    <div class="p-6 border-b border-gray-700">
        <h2 class="text-xl font-bold text-white">Estados de Venezuela</h2>
        <p class="text-sm text-gray-400 mt-1">Gestión de Practicas Profesionales por Estado</p>
    </div>

    <!-- States List with Accordions - CON SCROLL MEJORADO -->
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-Z">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-Z"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Amazonas</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-Z"
                                data-estado-nombre="Amazonas">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-Z"
                                data-estado-nombre="Amazonas">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-B">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-B"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Anzoátegui</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-B"
                                data-estado-nombre="Anzoátegui">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-B"
                                data-estado-nombre="Anzoátegui">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-C">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-C"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Apure</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-C"
                                data-estado-nombre="Apure">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-C"
                                data-estado-nombre="Apure">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-D">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-D"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Aragua</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-D"
                                data-estado-nombre="Aragua">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-D"
                                data-estado-nombre="Aragua">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-E">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-E"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Barinas</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-E"
                                data-estado-nombre="Barinas">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-E"
                                data-estado-nombre="Barinas">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-F">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-F"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Bolívar</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-F"
                                data-estado-nombre="Bolívar">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-F"
                                data-estado-nombre="Bolívar">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-G">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-G"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Carabobo</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-G"
                                data-estado-nombre="Carabobo">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-G"
                                data-estado-nombre="Carabobo">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-H">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-H"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Cojedes</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-H"
                                data-estado-nombre="Cojedes">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-H"
                                data-estado-nombre="Cojedes">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-Y">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-Y"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Delta Amacuro</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-Y"
                                data-estado-nombre="Delta Amacuro">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-Y"
                                data-estado-nombre="Delta Amacuro">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-A">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-A"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Distrito Capital</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-A"
                                data-estado-nombre="Distrito Capital">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-A"
                                data-estado-nombre="Distrito Capital">
                            Editar
                        </button>
                    </div>
                </div>
            </div>

             <!-- Guyana esequiva #1F2937 -->
             <div class="border-b border-gray-700">
                <button class="accordion-toggle w-full px-4 py-3 flex justify-between items-center hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:bg-gray-800" aria-expanded="false">
                    <span class="font-medium">Esequibo</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content hidden px-4 pb-3 space-y-3">
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-ZA">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-ZA"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Guyana Esequiva</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-ZA"
                                data-estado-nombre="Guyana Esequiba">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-ZA"
                                data-estado-nombre="Guyana Esequiba">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-I">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-I"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Falcón</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-I"
                                data-estado-nombre="Falcón">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-I"
                                data-estado-nombre="Falcón">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-J">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-J"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Guárico</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-J"
                                data-estado-nombre="Guárico">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-J"
                                data-estado-nombre="Guárico">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-K">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-K"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Lara</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-K"
                                data-estado-nombre="Lara">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-K"
                                data-estado-nombre="Lara">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-L">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-L"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Mérida</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-L"
                                data-estado-nombre="Mérida">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-L"
                                data-estado-nombre="Mérida">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-M">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-M"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Miranda</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-M"
                                data-estado-nombre="Miranda">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-M"
                                data-estado-nombre="Miranda">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-N">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-N"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Monagas</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-N"
                                data-estado-nombre="Monagas">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-N"
                                data-estado-nombre="Monagas">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-O">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-O"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Nueva Esparta</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-O"
                                data-estado-nombre="Nueva Esparta">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-O"
                                data-estado-nombre="Nueva Esparta">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-P">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-P"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Portuguesa</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-P"
                                data-estado-nombre="Portuguesa">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-P"
                                data-estado-nombre="Portuguesa">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-R">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-R"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Sucre</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-R"
                                data-estado-nombre="Sucre">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-R"
                                data-estado-nombre="Sucre">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-S">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-S"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Táchira</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-S"
                                data-estado-nombre="Táchira">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-S"
                                data-estado-nombre="Táchira">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-T">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-T"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Trujillo</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-T"
                                data-estado-nombre="Trujillo">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-T"
                                data-estado-nombre="Trujillo">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-X">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-X"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">La Guaira</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-X"
                                data-estado-nombre="La Guaira">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-X"
                                data-estado-nombre="La Guaira">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-U">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-U"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Yaracuy</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-U"
                                data-estado-nombre="Yaracuy">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-U"
                                data-estado-nombre="Yaracuy">
                            Editar
                        </button>
                    </div>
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
                    <!-- Estado actual -->
                    <div class="mb-2">
                        <div class="text-sm text-gray-400 mb-1">Estado actual:</div>
                        <div class="state-indicator relative group" data-state="VE-V">
                            <div class="w-8 h-8 rounded-full border-2 border-gray-600 estado-color" 
                                 data-state-id="VE-V"
                                 data-cantidad=""
                                 data-cantidad_a=""
                                 data-area_chamba=""
                                 data-descripcion="">
                            </div>
                            <!-- Tooltip con información -->
                            <div class="absolute z-20 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 w-48 shadow-lg estado-tooltip">
                                <div class="font-semibold mb-1">Zulia</div>
                                <div class="descripcion-content">Sin información registrada</div>
                                <div class="tareas-content mt-1"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="flex space-x-2">
                        <button type="button" 
                                class="btn-agregar flex-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors"
                                data-state="VE-V"
                                data-estado-nombre="Zulia">
                            Agregar
                        </button>
                        <button type="button" 
                                class="btn-editar flex-1 px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors"
                                data-state="VE-V"
                                data-estado-nombre="Zulia">
                            Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</aside>
@yield('content')
 
 </div>
@endyield

<!-- Modal para agregar/editar - ADAPTADO PARA CHAMBA -->
<div id="chamba-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 overflow-x-hidden overflow-y-auto bg-gray-900/80 backdrop-blur-sm">
        
        <div class="relative w-full max-w-md bg-gray-800 rounded-xl shadow-2xl border border-gray-700 transform transition-all">
            
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white tracking-tight" id="modal-title">
                        Agregar Datos de Practicas Profesionales
                    </h3>
                    <button type="button" id="close-modal" class="text-gray-400 hover:text-white bg-transparent hover:bg-gray-700 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form id="chamba-form" class="space-y-5">
                    @csrf
                    <input type="hidden" id="state_id" name="state_id">
                    <input type="hidden" id="is_edit" name="is_edit" value="0">
                    
                    <div>
                        <label class="block mb-1.5 text-sm font-semibold text-gray-300">Estado</label>
                        <input type="text" id="estado_nombre" 
                            class="w-full p-2.5 bg-gray-900 border border-gray-600 text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block cursor-not-allowed" 
                            readonly>
                    </div>

                    <!-- Campo Cantidad de Inserciones Laborales -->
                    <div>
                        <label for="cantidad" class="block mb-1.5 text-sm font-semibold text-gray-300">Cantidad de Inserciones Laborales</label>
                        <input type="text" id="cantidad" name="cantidad" 
                            class="w-full p-2.5 bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400"
                            placeholder="Número de inserciones laborales...">
                    </div>

                    <!-- Campo Cantidad de Acompañamientos -->
                    <div>
                        <label for="cantidad_A" class="block mb-1.5 text-sm font-semibold text-gray-300">Cantidad de Acompañamientos</label>
                        <input type="text" id="cantidad_A" name="cantidad_A" 
                            class="w-full p-2.5 bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400"
                            placeholder="Número de acompañamientos...">
                    </div>

                    <!-- Dropdown para Área de Chamba (checkbox múltiple) -->
                    <div>
                        <label class="block mb-3 text-sm font-semibold text-gray-300">Área de Pasantías (puede seleccionar varios)</label>
                        
                        <div class="relative" id="area-dropdown">
                            <button type="button" id="dropdown-button" class="w-full p-2.5 bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 flex justify-between items-center">
                                <span id="selected-areas">Seleccionar áreas...</span>
                                <svg class="w-5 h-5 ml-2 transition-transform duration-300" id="dropdown-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div id="dropdown-checkbox-panel" class="hidden absolute z-10 w-full mt-1 bg-gray-900 border border-gray-600 rounded-lg shadow-xl max-h-60 overflow-y-auto">
                                <div class="p-2 space-y-2" id="checkbox-container">
                                    <label class="flex items-center p-2 hover:bg-gray-800 rounded cursor-pointer transition-colors">
                                        <input type="checkbox" name="area_chamba[]" value="Administrativos" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-offset-gray-800 area-checkbox">
                                        <span class="ml-3 text-sm font-medium text-gray-200">Administrativos</span>
                                    </label>
                                    <label class="flex items-center p-2 hover:bg-gray-800 rounded cursor-pointer transition-colors">
                                        <input type="checkbox" name="area_chamba[]" value="Salud" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-offset-gray-800 area-checkbox">
                                        <span class="ml-3 text-sm font-medium text-gray-200">Salud</span>
                                    </label>
                                    <label class="flex items-center p-2 hover:bg-gray-800 rounded cursor-pointer transition-colors">
                                        <input type="checkbox" name="area_chamba[]" value="Comercio" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-offset-gray-800 area-checkbox">
                                        <span class="ml-3 text-sm font-medium text-gray-200">Comercio</span>
                                    </label>
                                    <label class="flex items-center p-2 hover:bg-gray-800 rounded cursor-pointer transition-colors">
                                        <input type="checkbox" name="area_chamba[]" value="Servicios" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-offset-gray-800 area-checkbox">
                                        <span class="ml-3 text-sm font-medium text-gray-200">Servicios</span>
                                    </label>
                                    <label class="flex items-center p-2 hover:bg-gray-800 rounded cursor-pointer transition-colors">
                                        <input type="checkbox" name="area_chamba[]" value="Industrial" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-offset-gray-800 area-checkbox">
                                        <span class="ml-3 text-sm font-medium text-gray-200">Industrial</span>
                                    </label>
                                    <label class="flex items-center p-2 hover:bg-gray-800 rounded cursor-pointer transition-colors">
                                        <input type="checkbox" name="area_chamba[]" value="Tecnología" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-offset-gray-800 area-checkbox">
                                        <span class="ml-3 text-sm font-medium text-gray-200">Tecnología</span>
                                    </label>
                                    <label class="flex items-center p-2 hover:bg-gray-800 rounded cursor-pointer transition-colors">
                                        <input type="checkbox" name="area_chamba[]" value="Formacion" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-offset-gray-800 area-checkbox">
                                        <span class="ml-3 text-sm font-medium text-gray-200">Formación</span>
                                    </label>
                                    <label class="flex items-center p-2 hover:bg-gray-800 rounded cursor-pointer transition-colors">
                                        <input type="checkbox" name="area_chamba[]" value="Otro" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-offset-gray-800 area-checkbox">
                                        <span class="ml-3 text-sm font-medium text-gray-200">Otro</span>
                                    </label>
                                </div>
                                
                                <div class="sticky bottom-0 bg-gray-900 border-t border-gray-700 p-2 flex justify-between">
                                    <button type="button" id="select-all-btn" class="px-3 py-1.5 text-xs bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors">
                                        Seleccionar todos
                                    </button>
                                    <button type="button" id="deselect-all-btn" class="px-3 py-1.5 text-xs bg-gray-700 hover:bg-gray-600 text-white rounded transition-colors">
                                        Limpiar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="descripcion" class="block mb-1.5 text-sm font-semibold text-gray-300">Descripción</label>
                        <textarea id="descripcion" name="descripcion" rows="3" 
                            class="block p-2.5 w-full text-sm text-white bg-gray-900 rounded-lg border border-gray-600 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400" 
                            placeholder="Detalles adicionales..."></textarea>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-2">
                        <button type="button" id="cancel-modal" 
                            class="px-5 py-2.5 text-sm font-medium text-white bg-gray-700 border border-gray-600 rounded-lg hover:bg-gray-600 focus:ring-4 focus:outline-none focus:ring-gray-700 transition-all">
                            Cancelar
                        </button>
                        <button type="submit" 
                            class="px-5 py-2.5 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-800 transition-all shadow-lg shadow-blue-900/20">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @auth
    <script src="{{ asset('js/session-timeout.js') }}"></script>
@endauth

<!-- JavaScript adaptado para Chamba -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variables globales
    let currentState = '';
    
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

    // Modal elements
    const modal = document.getElementById('chamba-modal');
    const closeModalBtn = document.getElementById('close-modal');
    const cancelModalBtn = document.getElementById('cancel-modal');
    const form = document.getElementById('chamba-form');
    const areaCheckboxes = document.querySelectorAll('.area-checkbox');
    const estadoNombreInput = document.getElementById('estado_nombre');
    const stateIdInput = document.getElementById('state_id');
    const isEditInput = document.getElementById('is_edit');
    const modalTitle = document.getElementById('modal-title');

    // Elementos del dropdown
    const dropdownButton = document.getElementById('dropdown-button');
    const dropdownPanel = document.getElementById('dropdown-checkbox-panel');
    const dropdownArrow = document.getElementById('dropdown-arrow');
    const selectedAreas = document.getElementById('selected-areas');
    const selectAllBtn = document.getElementById('select-all-btn');
    const deselectAllBtn = document.getElementById('deselect-all-btn');

    // Toggle dropdown
    dropdownButton.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdownPanel.classList.toggle('hidden');
        dropdownArrow.classList.toggle('rotate-180');
    });

    // Cerrar dropdown al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (!dropdownButton.contains(e.target) && !dropdownPanel.contains(e.target)) {
            dropdownPanel.classList.add('hidden');
            dropdownArrow.classList.remove('rotate-180');
        }
    });

    // Actualizar texto del botón cuando cambian los checkboxes
    function updateSelectedText() {
        const checked = Array.from(areaCheckboxes).filter(cb => cb.checked);
        if (checked.length === 0) {
            selectedAreas.textContent = 'Seleccionar áreas...';
            selectedAreas.classList.remove('text-blue-400');
        } else {
            const names = checked.map(cb => {
                const label = cb.closest('label');
                const span = label ? label.querySelector('span:not(.ml-auto)') : null;
                return span ? span.textContent.trim() : cb.value;
            });
            selectedAreas.textContent = names.join(', ');
            selectedAreas.classList.add('text-blue-400');
        }
    }

    // Escuchar cambios en checkboxes
    areaCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedText);
    });

    // Seleccionar todos
    selectAllBtn.addEventListener('click', function() {
        areaCheckboxes.forEach(cb => cb.checked = true);
        updateSelectedText();
    });

    // Limpiar todos
    deselectAllBtn.addEventListener('click', function() {
        areaCheckboxes.forEach(cb => cb.checked = false);
        updateSelectedText();
    });

    // Cargar datos existentes desde MySQL
    loadServerData();

    // Abrir modal para agregar
    document.querySelectorAll('.btn-agregar').forEach(button => {
        button.addEventListener('click', function() {
            const state = this.getAttribute('data-state');
            const estadoNombre = this.getAttribute('data-estado-nombre');
            
            openModal(state, estadoNombre, false);
        });
    });

    // Event listener para EDITAR - RUTA PARA CHAMBA
    document.querySelectorAll('.btn-editar').forEach(button => {
        button.addEventListener('click', function() {
            const state = this.getAttribute('data-state');
            const estadoNombre = this.getAttribute('data-estado-nombre');
            
            console.log('🔍 Editando estado:', state, estadoNombre);
            
            fetch(`{{ url("chamba/state") }}/${state}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('📡 Status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('✅ Datos recibidos:', data);
                
                if (data.success && data.data) {
                    console.log('🎉 Datos listos para editar:', data.data);
                    openModal(state, estadoNombre, true, data.data);
                } else {
                    console.log('ℹ️ Sin datos → Modo AGREGAR');
                    openModal(state, estadoNombre, false);
                }
            })
            .catch(error => {
                console.error('❌ Error:', error);
                console.log('ℹ️ Sin datos → Modo AGREGAR');
                openModal(state, estadoNombre, false);
            });
        });
    });

    // Cerrar modal
    closeModalBtn.addEventListener('click', closeModal);
    cancelModalBtn.addEventListener('click', closeModal);

    // Manejar envío del formulario
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const stateId = stateIdInput.value;
        const estadoNombre = estadoNombreInput.value;
        const isEdit = isEditInput.value === '1';
        
        // Obtener áreas seleccionadas
        const areasSeleccionadas = [];
        areaCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                areasSeleccionadas.push(checkbox.value);
            }
        });
        
        const cantidad = document.getElementById('cantidad').value;
        const cantidad_A = document.getElementById('cantidad_A').value;
        const descripcion = document.getElementById('descripcion').value;
        
        // Guardar datos directamente en MySQL
        saveToServer(stateId, cantidad, cantidad_A, areasSeleccionadas, descripcion, estadoNombre);
        
        // Cerrar modal
        closeModal();
    });

    // Función para abrir el modal
    function openModal(state, estadoNombre, isEdit, existingData = null) {
        currentState = state;
        estadoNombreInput.value = estadoNombre;
        stateIdInput.value = state;
        isEditInput.value = isEdit ? '1' : '0';
        modalTitle.textContent = isEdit ? 'Editar Datos de Pasantías' : 'Agregar Datos de Pasantías';
        
        // Limpiar formulario
        areaCheckboxes.forEach(checkbox => checkbox.checked = false);
        document.getElementById('cantidad').value = '';
        document.getElementById('cantidad_A').value = '';
        document.getElementById('descripcion').value = '';
        
        // Si es edición y hay datos existentes, cargarlos
        if (isEdit && existingData) {
            // Parsear área_chamba si es string JSON
            let areasArray = [];
            if (existingData.area_chamba) {
                if (typeof existingData.area_chamba === 'string') {
                    try {
                        areasArray = JSON.parse(existingData.area_chamba);
                    } catch {
                        areasArray = [existingData.area_chamba];
                    }
                } else if (Array.isArray(existingData.area_chamba)) {
                    areasArray = existingData.area_chamba;
                }
            }
            
            // Marcar checkboxes correspondientes
            areaCheckboxes.forEach(checkbox => {
                checkbox.checked = areasArray.includes(checkbox.value);
            });
            
            document.getElementById('cantidad').value = existingData.cantidad || '';
            document.getElementById('cantidad_A').value = existingData.cantidad_A || '';
            document.getElementById('descripcion').value = existingData.descripcion || '';
            updateSelectedText();
        }
        
        modal.classList.remove('hidden');
    }

    function closeModal() {
        modal.classList.add('hidden');
        dropdownPanel.classList.add('hidden');
        dropdownArrow.classList.remove('rotate-180');
    }

    // Función para guardar en MySQL
    function saveToServer(stateId, cantidad, cantidad_A, areasArray, descripcion, estadoNombre) {
        let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        if (!csrfToken) {
            console.error('No se encontró CSRF token');
            Swal.fire({
                icon: 'error',
                title: 'Error de seguridad',
                text: 'No se encontró el token CSRF',
                background: '#1f2937',
                color: '#fff',
                confirmButtonColor: '#3b82f6'
            });
            return;
        }
        
        console.log('Enviando datos:', {
            state_id: stateId,
            cantidad: cantidad,
            cantidad_A: cantidad_A,
            area_chamba: areasArray,
            descripcion: descripcion
        });
        
        fetch('{{ route("chamba.save") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                state_id: stateId,
                cantidad: cantidad,
                cantidad_A: cantidad_A,
                area_chamba: areasArray,
                descripcion: descripcion
            })
        })
        .then(async response => {
            console.log('Respuesta del servidor - Status:', response.status);
            const text = await response.text();
            console.log('Respuesta del servidor - Texto:', text);
            
            if (!response.ok) {
                throw new Error(`Error HTTP ${response.status}: ${text}`);
            }
            
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('Error al parsear JSON:', e);
                throw new Error('La respuesta no es JSON válido: ' + text.substring(0, 200));
            }
        })
        .then(data => {
            console.log('Datos parseados:', data);
            if (data.success) {
                console.log('Datos guardados en MySQL correctamente:', data);
                
                // Actualizar UI inmediatamente
                updateUI(stateId, cantidad, cantidad_A, areasArray, descripcion, estadoNombre);
                
                Swal.fire({
                    icon: 'success',
                    title: '¡Guardado!',
                    text: 'Los datos se guardaron en la base de datos',
                    background: '#1f2937',
                    color: '#fff',
                    confirmButtonColor: '#3b82f6',
                    timer: 1500,
                    showConfirmButton: false
                });
            } else {
                throw new Error(data.message || 'Error al guardar');
            }
        })
        .catch(error => {
            console.error('Error completo:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                html: `No se pudo guardar en la base de datos<br><small class="text-gray-400">${error.message}</small>`,
                background: '#1f2937',
                color: '#fff',
                confirmButtonColor: '#3b82f6'
            });
        });
    }

    // Función para actualizar la UI
    function updateUI(stateId, cantidad, cantidad_A, areasArray, descripcion, estadoNombre) {
        const estadoElement = document.querySelector(`.estado-color[data-state-id="${stateId}"]`);
        if (estadoElement) {
            estadoElement.setAttribute('data-cantidad', cantidad);
            estadoElement.setAttribute('data-cantidad_a', cantidad_A);
            estadoElement.setAttribute('data-area_chamba', JSON.stringify(areasArray));
            estadoElement.setAttribute('data-descripcion', descripcion);
            
            // Color según tenga o no datos
            if (cantidad || cantidad_A || (areasArray && areasArray.length > 0)) {
                estadoElement.className = 'w-8 h-8 rounded-full border-2 border-gray-600 estado-color bg-green-500';
            } else {
                estadoElement.className = 'w-8 h-8 rounded-full border-2 border-gray-600 estado-color bg-gray-500';
            }
            
            // Actualizar tooltip del sidebar
            const tooltip = estadoElement.parentElement.querySelector('.estado-tooltip');
            if (tooltip) {
                let infoText = '';
                if (cantidad) infoText += `Inserciones Laborales: ${cantidad}<br>`;
                if (cantidad_A) infoText += `Acompañamientos: ${cantidad_A}<br>`;
                if (areasArray && areasArray.length > 0) infoText += `Áreas: ${areasArray.join(', ')}<br>`;
                
                const descripcionContent = tooltip.querySelector('.descripcion-content');
                const tareasContent = tooltip.querySelector('.tareas-content');
                
                descripcionContent.innerHTML = infoText || 'Sin información registrada';
                tareasContent.innerHTML = descripcion ? `<span class="font-semibold text-green-400">Descripción:</span> ${descripcion}` : '';
                tooltip.querySelector('.font-semibold').textContent = estadoNombre;
            }
        }
        
        // Actualizar tooltip del mapa
        updateMapTooltip(stateId);
    }

    // Función para cargar datos desde MySQL
    function loadServerData() {
        console.log('🔄 Cargando datos del servidor...');
        fetch('{{ route("chamba.data") }}', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            console.log('📡 Respuesta HTTP:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('✅ Datos recibidos:', data);
            if (data.success && data.data && data.data.length > 0) {
                // Limpiar todos los estados primero
                document.querySelectorAll('.estado-color').forEach(element => {
                    element.setAttribute('data-cantidad', '');
                    element.setAttribute('data-cantidad_a', '');
                    element.setAttribute('data-area_chamba', '[]');
                    element.setAttribute('data-descripcion', '');
                    element.className = 'w-8 h-8 rounded-full border-2 border-gray-600 estado-color bg-gray-500';
                });

                // Cargar datos del servidor
                data.data.forEach(item => {
                    const estadoElement = document.querySelector(`.estado-color[data-state-id="${item.state_id}"]`);
                    if (estadoElement) {
                        const sidebarItem = estadoElement.closest('.border-b');
                        const estadoNombre = sidebarItem?.querySelector('.font-medium')?.textContent || 'Estado';
                        
                        const areasArray = Array.isArray(item.area_chamba) ? item.area_chamba : [];
                        
                        updateUI(item.state_id, item.cantidad || '', item.cantidad_A || '', areasArray, item.descripcion || '', estadoNombre);
                    }
                });
                console.log('🎉 Datos cargados correctamente en la UI');
            } else {
                console.log('ℹ️ No hay datos en la base de datos');
            }
        })
        .catch(error => {
            console.error('❌ Error al cargar datos del servidor:', error);
        });
    }
});

/* Tooltip mejorado para el mapa */
const mapTooltip = document.createElement('div');
mapTooltip.id = 'map-tooltip';
mapTooltip.className = 'absolute z-50 hidden bg-gray-900 text-white text-sm rounded-xl p-4 shadow-2xl border border-gray-700 max-w-sm';
document.body.appendChild(mapTooltip);

let currentStateId = null;
let tooltipTimeout = null;

// Función para ocultar el tooltip con delay
function hideTooltipWithDelay() {
    if (tooltipTimeout) clearTimeout(tooltipTimeout);
    tooltipTimeout = setTimeout(() => {
        mapTooltip.classList.add('hidden');
        if (currentStateId) {
            const currentPath = document.getElementById(currentStateId);
            if (currentPath) {
                currentPath.style.strokeWidth = '1.5px';
                currentPath.style.stroke = '#4B5563';
                currentPath.style.filter = 'none';
            }
            currentStateId = null;
        }
    }, 200);
}

mapTooltip.addEventListener('mouseenter', () => {
    if (tooltipTimeout) clearTimeout(tooltipTimeout);
});

mapTooltip.addEventListener('mouseleave', () => {
    hideTooltipWithDelay();
});

function updateMapTooltip(stateId) {
    console.log(`Tooltip actualizado para ${stateId}`);
}

// Aplicar hover a los paths del SVG
document.querySelectorAll('.mapsvg-region').forEach(path => {
    const stateId = path.id;
    if (!stateId || !stateId.startsWith('VE-')) return;
    
    path.addEventListener('mouseenter', function(e) {
        if (tooltipTimeout) clearTimeout(tooltipTimeout);
        
        currentStateId = stateId;
        const estadoElement = document.querySelector(`.estado-color[data-state-id="${stateId}"]`);
        let estadoNombre = 'Estado desconocido';
        let cantidad = '';
        let cantidad_A = '';
        let areasArray = [];
        let descripcion = 'Sin información registrada';
        
        // Obtener nombre del estado desde el sidebar
        const sidebarItem = estadoElement?.closest('.border-b');
        if (sidebarItem) {
            const estadoHeader = sidebarItem.querySelector('.font-medium');
            if (estadoHeader) estadoNombre = estadoHeader.textContent;
        }
        
        if (estadoElement) {
            // Obtener datos de los atributos data-* del layout
            cantidad = estadoElement.getAttribute('data-cantidad') || '';
            cantidad_A = estadoElement.getAttribute('data-cantidad_a') || '';
            const savedAreas = estadoElement.getAttribute('data-area_chamba') || '[]';
            const savedDesc = estadoElement.getAttribute('data-descripcion') || '';
            
            // Parsear áreas
            try {
                areasArray = JSON.parse(savedAreas);
                if (!Array.isArray(areasArray)) areasArray = [];
            } catch {
                areasArray = savedAreas ? [savedAreas] : [];
            }
            
            if (savedDesc) descripcion = savedDesc;
        }
        
        // Construir HTML del tooltip con los campos de CHAMBA
        let tooltipHTML = `<div class="map-tooltip-title">${estadoNombre}</div>`;

        // Mostrar Inserciones Laborales si existe
        if (cantidad && cantidad !== '') {
            tooltipHTML += `
                <div class="map-tooltip-produccion">
                    <span>✅ Inserciones Laborales:</span>
                    <div class="map-tooltip-produccion-items">
                        <span class="produccion-tag">${cantidad}</span>
                    </div>
                </div>
            `;
        }

        // Mostrar Acompañamientos si existe
        if (cantidad_A && cantidad_A !== '') {
            tooltipHTML += `
                <div class="map-tooltip-produccion">
                    <span>🤝 Acompañamientos:</span>
                    <div class="map-tooltip-produccion-items">
                        <span class="produccion-tag">${cantidad_A}</span>
                    </div>
                </div>
            `;
        }

        // Mostrar Áreas de Chamba si existen
        if (areasArray.length > 0) {
            tooltipHTML += `
                <div class="map-tooltip-produccion">
                    <span>📂 Áreas de Practicas Profesionales:</span>
                    <div class="map-tooltip-produccion-items">
                        ${areasArray.map(a => `<span class="produccion-tag">${a}</span>`).join('')}
                    </div>
                </div>
            `;
        }

        // Mostrar mensaje si no hay ningún dato
        if (!cantidad && !cantidad_A && areasArray.length === 0) {
            tooltipHTML += `<div class="map-tooltip-empty">📭 Sin información registrada</div>`;
        }

        // Mostrar descripción si existe y no es la predeterminada
        if (descripcion && descripcion !== 'Sin información registrada' && descripcion !== '') {
            tooltipHTML += `<div class="map-tooltip-desc">📝 ${descripcion}</div>`;
        }

        mapTooltip.innerHTML = tooltipHTML;
        mapTooltip.classList.remove('hidden');

        // Resaltar estado en el mapa
        path.style.strokeWidth = '3px';
        path.style.stroke = '#60a5fa';
        path.style.filter = 'drop-shadow(0 0 8px rgba(96, 165, 250, 0.5))';
    });

    path.addEventListener('mousemove', function(e) {
        if (mapTooltip.classList.contains('hidden')) return;
        
        const offsetY = 20;
        
        // Calcular posición centrada
        const tooltipWidth = mapTooltip.offsetWidth;
        let leftPos = e.pageX - (tooltipWidth / 2);
        
        // Verificar límites de la pantalla
        const viewportWidth = window.innerWidth;
        const viewportHeight = window.innerHeight;
        
        // Ajustar si se sale por los lados
        if (leftPos < 10) {
            leftPos = 10;
        }
        if (leftPos + tooltipWidth > viewportWidth - 10) {
            leftPos = viewportWidth - tooltipWidth - 10;
        }
        
        // Posición vertical
        let topPos = e.pageY + offsetY;
        
        // Si se sale por abajo, mostrar arriba del cursor
        if (topPos + mapTooltip.offsetHeight > viewportHeight - 10) {
            topPos = e.pageY - mapTooltip.offsetHeight - offsetY;
        }
        
        // Asegurar que no se salga por arriba
        if (topPos < 10) {
            topPos = 10;
        }
        
        mapTooltip.style.left = leftPos + 'px';
        mapTooltip.style.top = topPos + 'px';
    });

    path.addEventListener('mouseleave', function() {
        // Restaurar estilo original
        path.style.strokeWidth = '1.5px';
        path.style.stroke = '#4B5563';
        path.style.filter = 'none';
        hideTooltipWithDelay();
    });

    path.style.cursor = 'pointer';
    path.style.transition = 'all 0.2s ease';
});

function updateMapTooltip(stateId) {
    // Forzar actualización en el próximo hover
    console.log(`Tooltip actualizado para ${stateId}`);
}


//dropdown header
function toggleDropdown() {
    const menu = document.getElementById('dropdown-menu');
    const arrow = document.getElementById('dropdown-arrow');
    
    const otherMenus = document.querySelectorAll('#dropdown-menu');
    otherMenus.forEach(item => {
        if (item !== menu && !item.classList.contains('hidden')) {
            item.classList.add('hidden');
        }
    });
    
    menu.classList.toggle('hidden');
    arrow.classList.toggle('rotate-180');
}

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