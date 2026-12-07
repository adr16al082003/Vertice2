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
            <p class="text-sm text-gray-600 mt-1">"Manos Al Campo"</p>
        </div>
        <div class="flex space-x-3 mt-3 sm:mt-0">
            <a href="{{ route('adminPr.show', $registro->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Ver Detalles
            </a>
            <a href="{{ route('adminPr.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <!-- Formulario de Edición -->
    <form action="{{ route('adminPr.update', $registro->id) }}" method="POST" class="space-y-6">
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
        
        <!-- Datos Específicos Conuco Joven -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-green-100">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-800">Datos del Programa: "Manos Al Campo"</h2>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Unidad de Producción Agrícola</label>
                        <input type="text" name="nombre_unidad" value="{{ old('nombre_unidad', $datos['nombre_unidad'] ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tenencia de la Tierra</label>
                        <select name="tenencia_tierra" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione...</option>
                            <option value="propia" {{ ($datos['tenencia_tierra'] ?? '') == 'propia' ? 'selected' : '' }}>Propia</option>
                            <option value="arrendada" {{ ($datos['tenencia_tierra'] ?? '') == 'arrendada' ? 'selected' : '' }}>Arrendada</option>
                            <option value="comodato" {{ ($datos['tenencia_tierra'] ?? '') == 'comodato' ? 'selected' : '' }}>Comodato</option>
                            <option value="adjudicacion" {{ ($datos['tenencia_tierra'] ?? '') == 'adjudicacion' ? 'selected' : '' }}>Adjudicación</option>
                            <option value="ocupacion" {{ ($datos['tenencia_tierra'] ?? '') == 'ocupacion' ? 'selected' : '' }}>Ocupación de hecho</option>
                            <option value="otros" {{ ($datos['tenencia_tierra'] ?? '') == 'otros' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Hectáreas (Ha)</label>
                        <input type="text" name="hectareas" value="{{ old('hectareas', $datos['hectareas'] ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Vocación Productiva</label>
                        <select name="vocacion" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="vegetal" {{ ($datos['vocacion'] ?? '') == 'vegetal' ? 'selected' : '' }}>Producción Vegetal</option>
                            <option value="animal" {{ ($datos['vocacion'] ?? '') == 'animal' ? 'selected' : '' }}>Producción Animal</option>
                            <option value="mixta" {{ ($datos['vocacion'] ?? '') == 'mixta' ? 'selected' : '' }}>Mixta</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cantidad de Trabajadores</label>
                        <input type="number" name="cantidad_personas" value="{{ old('cantidad_personas', $datos['cantidad_personas'] ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Rubros Principales</label>
                        <textarea name="rubros" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('rubros', $datos['rubros'] ?? '') }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Producción (Ton, cestas, sacos)</label>
                        <input type="text" name="cantidad_produccion" value="{{ old('cantidad_produccion', $datos['cantidad_produccion'] ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">¿Posee Proyecto Presentado?</label>
                        <select name="tiene_proyecto" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="si" {{ ($datos['tiene_proyecto'] ?? '') == 'si' ? 'selected' : '' }}>Sí</option>
                            <option value="no" {{ ($datos['tiene_proyecto'] ?? '') == 'no' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilar de Acompañamiento Requerido</label>
                        <select name="pilar_acompanamiento" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="entrega_tierras" {{ ($datos['pilar_acompanamiento'] ?? '') == 'entrega_tierras' ? 'selected' : '' }}>Orientación y acompañamiento en entrega de tierras</option>
                            <option value="formativo_tecnico" {{ ($datos['pilar_acompanamiento'] ?? '') == 'formativo_tecnico' ? 'selected' : '' }}>Acompañamiento formativo y técnico</option>
                            <option value="dotacion_financiamiento" {{ ($datos['pilar_acompanamiento'] ?? '') == 'dotacion_financiamiento' ? 'selected' : '' }}>Dotación y financiamiento</option>
                            <option value="distribucion_logistica" {{ ($datos['pilar_acompanamiento'] ?? '') == 'distribucion_logistica' ? 'selected' : '' }}>Distribución, logística y comercialización</option>
                            <option value="otros" {{ ($datos['pilar_acompanamiento'] ?? '') == 'otros' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Descripción del Requerimiento</label>
                        <textarea name="requerimiento" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('requerimiento', $datos['requerimiento'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botones -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('adminPr.index') }}" class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg transition-colors">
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