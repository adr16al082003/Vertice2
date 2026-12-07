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
            <p class="text-sm text-gray-600 mt-1">Prácticas Profesionales</p>
        </div>
        <div class="flex space-x-3 mt-3 sm:mt-0">
            <a href="{{ route('adminCh.show', $registro->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Ver Detalles
            </a>
            <a href="{{ route('adminCh.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <!-- Formulario de Edición -->
    <form action="{{ route('adminCh.update', $registro->id) }}" method="POST" class="space-y-6">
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
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Estado del Registro</label>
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
        
        <!-- Datos Específicos Mi Primera Chamba -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-orange-50 to-orange-100">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-800">Datos del Programa: Mi Primera Chamba</h2>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">¿Posee experiencia laboral?</label>
                        <select name="experiencia_laboral" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="si" {{ ($datos['experiencia_laboral'] ?? '') == 'si' ? 'selected' : '' }}>Sí</option>
                            <option value="no" {{ ($datos['experiencia_laboral'] ?? '') == 'no' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nivel de instrucción</label>
                        <select name="nivel_instruccion" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="bachiller" {{ ($datos['nivel_instruccion'] ?? '') == 'bachiller' ? 'selected' : '' }}>Bachiller</option>
                            <option value="tecnico" {{ ($datos['nivel_instruccion'] ?? '') == 'tecnico' ? 'selected' : '' }}>TSU</option>
                            <option value="licenciado" {{ ($datos['nivel_instruccion'] ?? '') == 'licenciado' ? 'selected' : '' }}>Licenciado / Ingeniero</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Área de interés laboral</label>
                        <select name="area_interes" id="areaInteres" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="administrativo" {{ ($datos['area_interes'] ?? '') == 'administrativo' ? 'selected' : '' }}>Administrativo</option>
                            <option value="tecnologia" {{ ($datos['area_interes'] ?? '') == 'tecnologia' ? 'selected' : '' }}>Tecnología</option>
                            <option value="comunicacion" {{ ($datos['area_interes'] ?? '') == 'comunicacion' ? 'selected' : '' }}>Comunicación</option>
                            <option value="pasantia" {{ ($datos['area_interes'] ?? '') == 'pasantia' ? 'selected' : '' }}>Pasantías</option>
                            <option value="otros_interes" {{ ($datos['area_interes'] ?? '') == 'otros_interes' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                    
                    <div id="otroInteresDiv" @style([
                    'display: block' => old('area_interes', $datos['area_interes'] ?? '') == 'otros_interes',
                    'display: none' => old('area_interes', $datos['area_interes'] ?? '') != 'otros_interes',])>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Especifique área</label>
                    <input type="text" name="otro_interes" value="{{ old('otro_interes', $datos['otro_interes'] ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Descripción de Competencia y Habilidades</label>
                        <textarea name="Hablilidades_competencia" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('Hablilidades_competencia', $datos['Hablilidades_competencia'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botones -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('adminCh.index') }}" class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg transition-colors">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                Guardar Cambios
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const areaInteresSelect = document.getElementById('areaInteres');
        const otroInteresDiv = document.getElementById('otroInteresDiv');
        
        if (areaInteresSelect && otroInteresDiv) {
            areaInteresSelect.addEventListener('change', function() {
                otroInteresDiv.style.display = this.value === 'otros_interes' ? 'block' : 'none';
            });
        }
    });
    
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