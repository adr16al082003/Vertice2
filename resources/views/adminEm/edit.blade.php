@extends('layouts.primero')

@section('content')

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            text: "{{ session('error') }}",
            showConfirmButton: true,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#ef4444',
            background: '#111827',
            color: '#f3f4f6'
        });
    });
</script>
@endif

<div class="container mx-auto px-4 py-6">
    <!-- Cabecera -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Editar Participante</h1>
            <p class="text-sm text-gray-600 mt-1">Crear y Crecer</p>
        </div>
        <div class="flex space-x-3 mt-3 sm:mt-0">
            <a href="{{ route('adminEm.show', $registro->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Ver Detalles
            </a>
            <a href="{{ route('adminEm.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <!-- Formulario de Edición -->
    <form action="{{ route('adminEm.update', $registro->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Información Personal -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <h2 class="text-xl font-semibold text-gray-800">Información Personal</h2>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre Completo *</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $registro->nombre) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Género *</label>
                        <select name="genero" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="F" {{ old('genero', $registro->genero) == 'F' ? 'selected' : '' }}>Femenino</option>
                            <option value="M" {{ old('genero', $registro->genero) == 'M' ? 'selected' : '' }}>Masculino</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nacionalidad *</label>
                        <select name="nacionalidad" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="V" {{ old('nacionalidad', $registro->nacionalidad) == 'V' ? 'selected' : '' }}>Venezolano</option>
                            <option value="E" {{ old('nacionalidad', $registro->nacionalidad) == 'E' ? 'selected' : '' }}>Extranjero</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cédula de Identidad *</label>
                        <input type="text" name="cedula" value="{{ old('cedula', $registro->cedula) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $registro->telefono) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Correo Electrónico *</label>
                        <input type="email" name="correo" value="{{ old('correo', $registro->correo) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Edad *</label>
                        <input type="number" name="edad" value="{{ old('edad', $registro->edad) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Fecha de Nacimiento *</label>
                        <input type="date" name="fecha" value="{{ old('fecha', isset($registro->fecha) ? \Carbon\Carbon::parse($registro->fecha)->format('Y-m-d') : '') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Estatus del Registro</label>
                        <select name="estatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="activo" {{ old('estatus', $registro->estatus) == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="pendiente" {{ old('estatus', $registro->estatus) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="inactivo" {{ old('estatus', $registro->estatus) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Ubicación Geográfica -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <h2 class="text-xl font-semibold text-gray-800">Ubicación Geográfica</h2>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Estado *</label>
                        <select name="estado" id="estadoSelect" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Cargando estados...</option>
                        </select>
                        <input type="hidden" id="currentEstado" value="{{ old('estado', $registro->estado) }}">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Municipio *</label>
                        <select name="municipio" id="municipioSelect" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione un municipio...</option>
                        </select>
                        <input type="hidden" id="currentMunicipio" value="{{ old('municipio', $registro->municipio) }}">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Parroquia *</label>
                        <select name="parroquia" id="parroquiaSelect" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione una parroquia...</option>
                        </select>
                        <input type="hidden" id="currentParroquia" value="{{ old('parroquia', $registro->parroquia) }}">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Comuna / Consejo Comunal *</label>
                        <select name="comuna" id="comunaSelect" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione una comuna...</option>
                        </select>
                        <input type="hidden" id="currentComuna" value="{{ old('comuna', $registro->comuna) }}">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Datos Específicos Emprender Juntos -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-emerald-50 to-emerald-100">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-emerald-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-800">Datos del Programa: Crear y Crecer</h2>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre del emprendimiento</label>
                        <input type="text" name="nombre_emprendimiento" value="{{ old('nombre_emprendimiento', $datos['nombre_emprendimiento'] ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Actividad económica</label>
                        <textarea name="actividad_economica" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('actividad_economica', $datos['actividad_economica'] ?? '') }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Forma de comercialización</label>
                        <select name="comercializacion" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="redes_sociales" {{ ($datos['comercializacion'] ?? '') == 'redes_sociales' ? 'selected' : '' }}>Redes sociales</option>
                            <option value="local_fisico" {{ ($datos['comercializacion'] ?? '') == 'local_fisico' ? 'selected' : '' }}>Local físico</option>
                            <option value="otros" {{ ($datos['comercializacion'] ?? '') == 'otros' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Documentos actuales (Seleccione)</label>
                        <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-2">
                            @php
                                $documentosSeleccionados = $datos['documentos'] ?? [];
                            @endphp
                            <label class="flex items-center text-sm">
                                <input type="checkbox" name="documentos[]" value="acta_constitutiva" class="mr-2 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" {{ in_array('acta_constitutiva', $documentosSeleccionados) ? 'checked' : '' }}> Acta constitutiva
                            </label>
                            <label class="flex items-center text-sm">
                                <input type="checkbox" name="documentos[]" value="registro_mercantil" class="mr-2 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" {{ in_array('registro_mercantil', $documentosSeleccionados) ? 'checked' : '' }}> Registro mercantil
                            </label>
                            <label class="flex items-center text-sm">
                                <input type="checkbox" name="documentos[]" value="rif" class="mr-2 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" {{ in_array('rif', $documentosSeleccionados) ? 'checked' : '' }}> RIF
                            </label>
                            <label class="flex items-center text-sm">
                                <input type="checkbox" name="documentos[]" value="permisos_sanitarios" class="mr-2 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" {{ in_array('permisos_sanitarios', $documentosSeleccionados) ? 'checked' : '' }}> Permisos sanitarios
                            </label>
                            <label class="flex items-center text-sm">
                                <input type="checkbox" name="documentos[]" value="inces" class="mr-2 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" {{ in_array('inces', $documentosSeleccionados) ? 'checked' : '' }}> INCES
                            </label>
                            <label class="flex items-center text-sm">
                                <input type="checkbox" name="documentos[]" value="otros" class="mr-2 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" {{ in_array('otros', $documentosSeleccionados) ? 'checked' : '' }}> Otros
                            </label>
                            <label class="flex items-center text-sm">
                                <input type="checkbox" name="documentos[]" value="ninguno" class="mr-2 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" {{ in_array('ninguno', $documentosSeleccionados) ? 'checked' : '' }}> Ninguno
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">¿Registrado en Plataforma Emprender Juntos?</label>
                        <select name="registrado_plataforma" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="si" {{ ($datos['registrado_plataforma'] ?? '') == 'si' ? 'selected' : '' }}>Sí</option>
                            <option value="no" {{ ($datos['registrado_plataforma'] ?? '') == 'no' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilar requerido</label>
                        <select name="pilar_emprender" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="formacion" {{ ($datos['pilar_emprender'] ?? '') == 'formacion' ? 'selected' : '' }}>Formación</option>
                            <option value="formalizacion" {{ ($datos['pilar_emprender'] ?? '') == 'formalizacion' ? 'selected' : '' }}>Formalización</option>
                            <option value="financiamiento" {{ ($datos['pilar_emprender'] ?? '') == 'financiamiento' ? 'selected' : '' }}>Financiamiento</option>
                            <option value="feria" {{ ($datos['pilar_emprender'] ?? '') == 'feria' ? 'selected' : '' }}>Feria</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Descripción del requerimiento</label>
                        <textarea name="requerimiento_emprender" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('requerimiento_emprender', $datos['requerimiento_emprender'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botones -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('adminEm.index') }}" class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg transition-colors">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                Guardar Cambios
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    let ubicacionData = null;

    const estadoSelect     = document.getElementById('estadoSelect');
    const municipioSelect  = document.getElementById('municipioSelect');
    const parroquiaSelect  = document.getElementById('parroquiaSelect');
    const comunaSelect     = document.getElementById('comunaSelect');

    const currentEstado    = document.getElementById('currentEstado')?.value || '';
    const currentMunicipio = document.getElementById('currentMunicipio')?.value || '';
    const currentParroquia = document.getElementById('currentParroquia')?.value || '';
    const currentComuna    = document.getElementById('currentComuna')?.value || '';

    async function cargarUbicacionData() {
        try {
            const response = await fetch('{{ asset("json/venezuela.json") }}');
            ubicacionData = await response.json();
            cargarEstados();
        } catch (error) {
            console.error('Error cargando datos de ubicación:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudieron cargar los datos de ubicación.',
                confirmButtonColor: '#4f46e5'
            });
        }
    }

    // Busca un estado/municipio/parroquia por id numérico O por nombre (por si el registro guarda el nombre)
    function findByIdOrName(list, value) {
        if (!value || !Array.isArray(list)) return null;
        return list.find(item =>
            String(item.id) === String(value) ||
            (item.nombre && item.nombre.toLowerCase() === String(value).toLowerCase())
        );
    }

    function cargarEstados() {
        if (!ubicacionData?.estados) return;

        estadoSelect.innerHTML = '<option value="">Seleccione un estado...</option>';
        ubicacionData.estados.forEach(estado => {
            const option = document.createElement('option');
            option.value = estado.id;
            option.textContent = estado.nombre;
            estadoSelect.appendChild(option);
        });

        // Preseleccionar el estado actual
        const estadoActual = findByIdOrName(ubicacionData.estados, currentEstado);
        if (estadoActual) {
            estadoSelect.value = estadoActual.id;
            cargarMunicipios(estadoActual.id, currentMunicipio, currentParroquia, currentComuna);
        } else if (currentEstado) {
            // Si no se encuentra el id, intenta por nombre directamente como value
            estadoSelect.value = currentEstado;
            if (estadoSelect.value) {
                cargarMunicipios(estadoSelect.value, currentMunicipio, currentParroquia, currentComuna);
            }
        }
    }

    function cargarMunicipios(estadoId, selectedMunicipio = '', selectedParroquia = '', selectedComuna = '') {
        municipioSelect.innerHTML = '<option value="">Seleccione un municipio...</option>';
        parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia...</option>';
        comunaSelect.innerHTML    = '<option value="">Seleccione una comuna...</option>';
        municipioSelect.disabled  = true;
        parroquiaSelect.disabled  = true;
        comunaSelect.disabled     = true;

        if (!estadoId || !ubicacionData?.detalles) return;

        // El JSON usa el id del estado como key en "detalles"
        const detalleEstado = ubicacionData.detalles[estadoId]
            || ubicacionData.detalles[String(estadoId)];

        if (!detalleEstado?.municipios) return;

        municipioSelect.disabled = false;
        detalleEstado.municipios.forEach(municipio => {
            const option = document.createElement('option');
            option.value = municipio.id;
            option.textContent = municipio.nombre;
            municipioSelect.appendChild(option);
        });

        // Preseleccionar municipio
        const municipioActual = findByIdOrName(detalleEstado.municipios, selectedMunicipio);
        if (municipioActual) {
            municipioSelect.value = municipioActual.id;
            cargarParroquias(estadoId, municipioActual.id, selectedParroquia, selectedComuna);
        }
    }

    function cargarParroquias(estadoId, municipioId, selectedParroquia = '', selectedComuna = '') {
        parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia...</option>';
        comunaSelect.innerHTML    = '<option value="">Seleccione una comuna...</option>';
        parroquiaSelect.disabled  = true;
        comunaSelect.disabled     = true;

        if (!estadoId || !municipioId || !ubicacionData?.detalles) return;

        const detalleEstado = ubicacionData.detalles[estadoId]
            || ubicacionData.detalles[String(estadoId)];
        if (!detalleEstado?.municipios) return;

        const municipio = detalleEstado.municipios.find(m => String(m.id) === String(municipioId));
        if (!municipio?.parroquias) return;

        parroquiaSelect.disabled = false;
        municipio.parroquias.forEach(parroquia => {
            const option = document.createElement('option');
            option.value = parroquia.id;
            option.textContent = parroquia.nombre;
            parroquiaSelect.appendChild(option);
        });

        // Preseleccionar parroquia
        const parroquiaActual = findByIdOrName(municipio.parroquias, selectedParroquia);
        if (parroquiaActual) {
            parroquiaSelect.value = parroquiaActual.id;
            cargarComunas(estadoId, municipioId, parroquiaActual.id, selectedComuna);
        }
    }

    function cargarComunas(estadoId, municipioId, parroquiaId, selectedComuna = '') {
        comunaSelect.innerHTML = '<option value="">Seleccione una comuna...</option>';
        comunaSelect.disabled  = true;

        if (!estadoId || !municipioId || !parroquiaId || !ubicacionData?.detalles) return;

        const detalleEstado = ubicacionData.detalles[estadoId]
            || ubicacionData.detalles[String(estadoId)];
        if (!detalleEstado?.municipios) return;

        const municipio = detalleEstado.municipios.find(m => String(m.id) === String(municipioId));
        if (!municipio?.parroquias) return;

        const parroquia = municipio.parroquias.find(p => String(p.id) === String(parroquiaId));
        if (!parroquia?.comunas) return;

        comunaSelect.disabled = false;
        parroquia.comunas.forEach(comuna => {
            const option = document.createElement('option');
            option.value = comuna.id;
            option.textContent = comuna.nombre;
            comunaSelect.appendChild(option);
        });

        const comunaActual = findByIdOrName(parroquia.comunas, selectedComuna);
        if (comunaActual) {
            comunaSelect.value = comunaActual.id;
        }
    }

    // Eventos encadenados
    estadoSelect.addEventListener('change', function () {
        cargarMunicipios(this.value);
    });
    municipioSelect.addEventListener('change', function () {
        cargarParroquias(estadoSelect.value, this.value);
    });
    parroquiaSelect.addEventListener('change', function () {
        cargarComunas(estadoSelect.value, municipioSelect.value, this.value);
    });

    // Init
    cargarUbicacionData();
});
</script>

@endsection