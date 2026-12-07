@extends('layouts.primero')

@section('content')

<div class="container mx-auto px-4 py-6">
    <!-- Cabecera -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Detalles del Participante</h1>
            <p class="text-sm text-gray-600 mt-1">Certificate Joven Venezuela</p>
        </div>
        <div class="flex space-x-3 mt-3 sm:mt-0">
            <a href="{{ route('adminCe.edit', $registro->id) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Editar
            </a>
            <a href="{{ route('adminCe.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <!-- Tarjeta de información -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-500 to-purple-600">
            <h2 class="text-xl font-semibold text-white">Información Personal</h2>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nombre Completo</label>
                        <p class="text-lg font-medium text-gray-900">{{ $registro->nombre }}</p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Género</label>
                        <p class="text-lg font-medium text-gray-900">
                            @if($registro->genero == 'F')
                                Femenino
                            @elseif($registro->genero == 'M')
                                Masculino
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nacionalidad</label>
                        <p class="text-lg font-medium text-gray-900">
                            @if($registro->nacionalidad == 'V')
                                Venezolano
                            @elseif($registro->nacionalidad == 'E')
                                Extranjero
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Cédula de Identidad</label>
                        <p class="text-lg font-medium text-gray-900">{{ $registro->cedula }}</p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Teléfono</label>
                        <p class="text-lg font-medium text-gray-900">{{ $registro->telefono ?? 'N/A' }}</p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Correo Electrónico</label>
                        <p class="text-lg font-medium text-gray-900">{{ $registro->correo }}</p>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Edad</label>
                        <p class="text-lg font-medium text-gray-900">{{ $registro->edad }} años</p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Fecha de Nacimiento</label>
                        <p class="text-lg font-medium text-gray-900">{{ \Carbon\Carbon::parse($registro->fecha)->format('d/m/Y') }}</p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Fecha de Registro</label>
                        <p class="text-lg font-medium text-gray-900">{{ \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y') }}</p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Estatus</label>
                        <p class="text-lg font-medium">
                            @if($registro->estatus == 'activo')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Activo</span>
                            @elseif($registro->estatus == 'pendiente')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                            @else
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactivo</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Información de Ubicación -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200 mt-6">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-500 to-blue-600">
            <h2 class="text-xl font-semibold text-white">Ubicación Geográfica</h2>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado</label>
                    <p class="text-lg font-medium text-gray-900">{{ $registro->estado }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Municipio</label>
                    <p class="text-lg font-medium text-gray-900">{{ $registro->municipio }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Parroquia</label>
                    <p class="text-lg font-medium text-gray-900">{{ $registro->parroquia }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Comuna / Consejo Comunal</label>
                    <p class="text-lg font-medium text-gray-900">{{ $registro->comuna }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Información Específica del Programa Certificate Joven -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200 mt-6">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-teal-500 to-teal-600">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <h2 class="text-xl font-semibold text-white">Datos del Programa: Certificate Joven Venezuela</h2>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Entidad de Trabajo Actual</label>
                    <p class="text-lg font-medium text-gray-900">{{ $datos['entidad_trabajo'] ?? 'N/A' }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Cargo que Ocupa</label>
                    <p class="text-lg font-medium text-gray-900">{{ $datos['cargo'] ?? 'N/A' }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Años Laborando</label>
                    <p class="text-lg font-medium text-gray-900">{{ $datos['anos_trabajando'] ?? 'N/A' }} años</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Certificación por Experiencia</label>
                    <p class="text-lg font-medium text-gray-900">{{ $datos['certificacion_experiencia'] ?? 'N/A' }}</p>
                </div>
                
                <div class="border-b pb-3 md:col-span-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Descripción del Requerimiento</label>
                    <p class="text-lg font-medium text-gray-900">{{ $datos['requerimiento_certificate'] ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection