@extends('layouts.primero')

@section('content')

<div class="container mx-auto px-4 py-6">
    <!-- Cabecera -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Detalles del Registro</h1>
            <p class="text-sm text-gray-600 mt-1">INJ - Registro #{{ $registro->id }}</p>
        </div>
        <div class="flex space-x-3 mt-3 sm:mt-0">
            <a href="{{ route('adminGe.edit', $registro->id) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Editar
            </a>
            <a href="{{ route('adminGe.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <!-- Tarjeta de Información Personal -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-500 to-purple-600">
            <h2 class="text-xl font-semibold text-white">Información Personal</h2>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Columna Izquierda -->
                <div class="space-y-4">
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">ID del Registro</label>
                        <p class="text-lg font-medium text-gray-900">#{{ $registro->id }}</p>
                    </div>

                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nombre Completo</label>
                        <p class="text-lg font-medium text-gray-900">{{ $registro->nombre }}</p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nacionalidad</label>
                        <p class="text-lg font-medium text-gray-900">
                            @if($registro->nacionalidad == 'V')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Venezolano
                                </span>
                            @elseif($registro->nacionalidad == 'E')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Extranjero
                                </span>
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Cédula de Identidad</label>
                        <p class="text-lg font-medium text-gray-900">
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                {{ $registro->cedula }}
                            </span>
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Teléfono</label>
                        <p class="text-lg font-medium text-gray-900">
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                {{ $registro->telefono ?? 'No registrado' }}
                            </span>
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Correo Electrónico</label>
                        <p class="text-lg font-medium text-gray-900">
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <a href="mailto:{{ $registro->correo }}" class="text-blue-600 hover:text-blue-800 hover:underline">
                                    {{ $registro->correo }}
                                </a>
                            </span>
                        </p>
                    </div>
                </div>
                
                <!-- Columna Derecha -->
                <div class="space-y-4">
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Edad</label>
                        <p class="text-lg font-medium text-gray-900">
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $registro->edad }} años
                            </span>
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Fecha de Nacimiento</label>
                        <p class="text-lg font-medium text-gray-900">
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ \Carbon\Carbon::parse($registro->fecha)->format('d/m/Y') }}
                            </span>
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Fecha de Registro</label>
                        <p class="text-lg font-medium text-gray-900">
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y H:i:s') }}
                            </span>
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Última Actualización</label>
                        <p class="text-lg font-medium text-gray-900">
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                {{ $registro->updated_at ? \Carbon\Carbon::parse($registro->updated_at)->format('d/m/Y H:i:s') : 'N/A' }}
                            </span>
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Tipo</label>
                        <p class="text-lg font-medium text-gray-900">
                            @if($registro->tipo)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $registro->tipo }}
                                </span>
                            @else
                                <span class="text-gray-400">No especificado</span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Estatus</label>
                        <p class="text-lg font-medium">
                            @if($registro->estatus == 'aprobado')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Aprobado
                                </span>
                            @elseif($registro->estatus == 'pendiente')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    Pendiente
                                </span>
                            @elseif($registro->estatus == 'rechazado')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    Rechazado
                                </span>
                            @elseif($registro->estatus == 'procesando')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <svg class="w-4 h-4 mr-1 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Procesando
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                    {{ $registro->estatus ?? 'No definido' }}
                                </span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta de Ubicación Geográfica -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200 mt-6">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-500 to-blue-600">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <h2 class="text-xl font-semibold text-white">Ubicación Geográfica</h2>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado</label>
                    <p class="text-lg font-medium text-gray-900" id="estadoNombre">
                        <span class="inline-flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            {{ $registro->estado }}
                        </span>
                    </p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Municipio</label>
                    <p class="text-lg font-medium text-gray-900" id="municipioNombre">
                        <span class="inline-flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            {{ $registro->municipio }}
                        </span>
                    </p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Parroquia</label>
                    <p class="text-lg font-medium text-gray-900" id="parroquiaNombre">
                        <span class="inline-flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            {{ $registro->parroquia }}
                        </span>
                    </p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Comuna / Consejo Comunal</label>
                    <p class="text-lg font-medium text-gray-900" id="comunaNombre">
                        <span class="inline-flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            {{ $registro->comuna }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta de Información Adicional -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200 mt-6">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-teal-500 to-teal-600">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h2 class="text-xl font-semibold text-white">Información Adicional</h2>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border-b pb-3 md:col-span-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Descripción</label>
                    <div class="mt-2 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-lg font-medium text-gray-900">
                            {{ $registro->descripcion ?? 'No hay descripción disponible' }}
                        </p>
                    </div>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Documentación</label>
                    <p class="text-lg font-medium text-gray-900">
                        @if($registro->documentacion)
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <a href="{{ asset('storage/' . $registro->documentacion ) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline">
                                    Ver documentación
                                </a>
                            </span>
                        @else
                            <span class="text-gray-400">No hay documentación</span>
                        @endif
                    </p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Imagen 1</label>
                    <p class="text-lg font-medium text-gray-900">
                        @if($registro->img1)
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <a href="{{  asset('storage/' . $registro->img1 ) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline">
                                    Ver imagen 1
                                </a>
                            </span>
                        @else
                            <span class="text-gray-400">No hay imagen</span>
                        @endif
                    </p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Imagen 2</label>
                    <p class="text-lg font-medium text-gray-900">
                        @if($registro->img2)
                            <span class="inline-flex items-center">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <a href="{{ asset('storage/' . $registro->img2) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline">
                                    Ver imagen 2
                                </a>
                            </span>
                        @else
                            <span class="text-gray-400">No hay imagen</span>
                        @endif
                    </p>
                </div>
                
                
            </div>
        </div>
    </div>

    

</div>

<!-- Script para mostrar nombres de ubicación en lugar de IDs -->
<script>
    document.addEventListener('DOMContentLoaded', async function() {
        // IDs guardados en el registro
        const estadoId = "{{ $registro->estado }}";
        const municipioId = "{{ $registro->municipio }}";
        const parroquiaId = "{{ $registro->parroquia }}";
        const comunaId = "{{ $registro->comuna }}";

        // Elementos donde mostraremos los nombres
        const estadoNombreEl = document.getElementById('estadoNombre');
        const municipioNombreEl = document.getElementById('municipioNombre');
        const parroquiaNombreEl = document.getElementById('parroquiaNombre');
        const comunaNombreEl = document.getElementById('comunaNombre');

        try {
            const response = await fetch('{{ asset("json/venezuela.json") }}');
            const data = await response.json();

            // Buscar nombre del estado
            let estadoNombre = estadoId;
            let municipioNombre = municipioId;
            let parroquiaNombre = parroquiaId;
            let comunaNombre = comunaId;

            if (data.estados && data.detalles) {
                const estado = data.estados.find(e => e.id == estadoId);
                if (estado) {
                    estadoNombre = estado.nombre;

                    const detalleEstado = data.detalles[estadoId];
                    if (detalleEstado && detalleEstado.municipios) {
                        const municipio = detalleEstado.municipios.find(m => m.id == municipioId);
                        if (municipio) {
                            municipioNombre = municipio.nombre;

                            if (municipio.parroquias) {
                                const parroquia = municipio.parroquias.find(p => p.id == parroquiaId);
                                if (parroquia) {
                                    parroquiaNombre = parroquia.nombre;

                                    if (parroquia.comunas) {
                                        const comuna = parroquia.comunas.find(c => c.id == comunaId);
                                        if (comuna) {
                                            comunaNombre = comuna.nombre;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Actualizar el DOM con los nombres encontrados (manteniendo el diseño)
            if (estadoNombreEl) {
                estadoNombreEl.innerHTML = `
                    <span class="inline-flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        ${estadoNombre}
                    </span>`;
            }
            if (municipioNombreEl) {
                municipioNombreEl.innerHTML = `
                    <span class="inline-flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        ${municipioNombre}
                    </span>`;
            }
            if (parroquiaNombreEl) {
                parroquiaNombreEl.innerHTML = `
                    <span class="inline-flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        ${parroquiaNombre}
                    </span>`;
            }
            if (comunaNombreEl) {
                comunaNombreEl.innerHTML = `
                    <span class="inline-flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        ${comunaNombre}
                    </span>`;
            }
        } catch (error) {
            console.error('Error al cargar los nombres de ubicación:', error);
            // Si falla, se mantienen los IDs originales
        }
    });
</script>
@endsection