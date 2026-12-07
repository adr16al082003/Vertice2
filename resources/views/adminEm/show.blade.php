@extends('layouts.primero')

@section('content')

<div class="container mx-auto px-4 py-6">
    <!-- Cabecera -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Detalles del Participante</h1>
            <p class="text-sm text-gray-600 mt-1">Crear y Crecer</p>
        </div>
        <div class="flex space-x-3 mt-3 sm:mt-0">
            <a href="{{ route('adminEm.edit', $registro->id) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Editar
            </a>
            <a href="{{ route('adminEm.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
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
    
    <!-- Información Específica del Programa Emprender Juntos -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200 mt-6">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-emerald-500 to-emerald-600">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <h2 class="text-xl font-semibold text-white">Datos del Programa: Crear y Crecer</h2>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nombre del Emprendimiento</label>
                    <p class="text-lg font-medium text-gray-900">{{ $datos['nombre_emprendimiento'] ?? 'N/A' }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Actividad Económica</label>
                    <p class="text-lg font-medium text-gray-900">{{ $datos['actividad_economica'] ?? 'N/A' }}</p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Forma de Comercialización</label>
                    <p class="text-lg font-medium text-gray-900">
                        @php
                            $comercializacion = [
                                'redes_sociales' => 'Redes sociales',
                                'local_fisico' => 'Local físico',
                                'otros' => 'Otros'
                            ];
                        @endphp
                        {{ $comercializacion[$datos['comercializacion']] ?? $datos['comercializacion'] ?? 'N/A' }}
                    </p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Documentos Actuales</label>
                    <p class="text-lg font-medium text-gray-900">
                        @php
                            $docLabels = [
                                'acta_constitutiva' => 'Acta constitutiva',
                                'registro_mercantil' => 'Registro mercantil',
                                'rif' => 'RIF',
                                'permisos_sanitarios' => 'Permisos sanitarios',
                                'inces' => 'INCES',
                                'otros' => 'Otros',
                                'ninguno' => 'Ninguno'
                            ];
                            $documentos = $datos['documentos'] ?? [];
                        @endphp
                        @if(count($documentos) > 0)
                            <div class="flex flex-wrap gap-2">
                                @foreach($documentos as $doc)
                                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">{{ $docLabels[$doc] ?? $doc }}</span>
                                @endforeach
                            </div>
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">¿Registrado en Plataforma Emprender Juntos?</label>
                    <p class="text-lg font-medium">
                        @if(($datos['registrado_plataforma'] ?? '') == 'si')
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Sí</span>
                        @elseif(($datos['registrado_plataforma'] ?? '') == 'no')
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">No</span>
                        @else
                        N/A
                        @endif
                    </p>
                </div>
                
                <div class="border-b pb-3">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pilar Requerido</label>
                    <p class="text-lg font-medium text-gray-900">
                        @php
                            $pilares = [
                                'formacion' => 'Formación',
                                'formalizacion' => 'Formalización',
                                'financiamiento' => 'Financiamiento',
                                'feria' => 'Feria'
                            ];
                        @endphp
                        {{ $pilares[$datos['pilar_emprender']] ?? $datos['pilar_emprender'] ?? 'N/A' }}
                    </p>
                </div>
                
                <div class="border-b pb-3 md:col-span-2">
                    <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Descripción del Requerimiento</label>
                    <p class="text-lg font-medium text-gray-900">{{ $datos['requerimiento_emprender'] ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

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