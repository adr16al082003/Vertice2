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

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Errores en el formulario',
            html: `{!! implode('<br>', $errors->all()) !!}`,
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
            <p class="text-sm text-gray-600 mt-1">INJ - Registro #{{ $registro->id }}</p>
        </div>
        <div class="flex space-x-3 mt-3 sm:mt-0">
            <a href="{{ route('adminGe.show', $registro->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Ver Detalles
            </a>
            <a href="{{ route('adminGe.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver
            </a>
        </div>
    </div>

    <!-- Formulario de Edición -->
    <form action="{{ route('adminGe.update', $registro->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- ===================== Información Personal ===================== -->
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
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipo de Proyecto</label>
                        <select name="tipo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccionar</option>
                            @foreach(['Agricola'=>'Agrícola','Social'=>'Social','Tecnologico'=>'Tecnológico','Innovacion'=>'Innovación'] as $val=>$label)
                                <option value="{{ $val }}" {{ old('tipo', $registro->tipo) == $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================== Ubicación Geográfica ===================== -->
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

        <!-- ===================== Información Adicional ===================== -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-teal-50 to-teal-100">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-teal-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-800">Información Adicional</h2>
                </div>
            </div>

            <div class="p-6 space-y-6">
                <!-- Descripción -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Descripción</label>
                    <textarea name="descripcion" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('descripcion', $registro->descripcion) }}</textarea>
                </div>

                <!-- Documentación actual + reemplazo -->
                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Documentación</label>

                    @if(!empty($registro->documentacion))
                        @php
                            $docUrl = \Illuminate\Support\Str::startsWith($registro->documentacion, ['http','/'])
                                ? $registro->documentacion
                                : asset('storage/' . $registro->documentacion);
                        @endphp
                        <div class="flex items-center gap-3 mb-3 p-3 bg-white rounded-lg border border-gray-200">
                            <svg class="w-8 h-8 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                            <div class="flex-1 min-w-0">
                                <a href="{{ $docUrl }}" target="_blank" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 truncate block">
                                    {{ basename($registro->documentacion) }}
                                </a>
                                <p class="text-xs text-gray-500">Documento actual</p>
                            </div>
                            <label class="flex items-center gap-1 text-xs text-red-600 cursor-pointer">
                                <input type="checkbox" name="eliminar_documentacion" value="1" class="rounded">
                                Eliminar
                            </label>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 italic mb-3">No hay documento guardado.</p>
                    @endif

                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        {{ !empty($registro->documentacion) ? 'Reemplazar documento (opcional)' : 'Subir documento (opcional)' }}
                    </label>
                    <input type="file" name="documentacion" accept=".pdf,.doc,.docx"
                        class="w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-xs text-gray-500 mt-1">PDF, DOC, DOCX (Max 5MB)</p>
                </div>

                <!-- Imágenes -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach(['img1' => 'Imagen 1', 'img2' => 'Imagen 2'] as $field => $label)
                        @php
                            $value = $registro->{$field};
                            $imgUrl = null;
                            if (!empty($value)) {
                                $imgUrl = \Illuminate\Support\Str::startsWith($value, ['http','/'])
                                    ? $value
                                    : asset('storage/' . $value);
                            }
                        @endphp
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">{{ $label }}</label>

                            @if($imgUrl)
                                <div class="relative mb-3 group">
                                    <img src="{{ $imgUrl }}" alt="{{ $label }}"
                                        class="w-full h-40 object-cover rounded-lg border border-gray-300 shadow-sm">
                                    <label class="absolute top-2 right-2 flex items-center gap-1 text-xs bg-white/90 backdrop-blur px-2 py-1 rounded-md text-red-600 cursor-pointer shadow">
                                        <input type="checkbox" name="eliminar_{{ $field }}" value="1" class="rounded">
                                        Eliminar
                                    </label>
                                </div>
                            @else
                                <div class="w-full h-40 flex items-center justify-center bg-gray-100 rounded-lg border border-dashed border-gray-300 mb-3">
                                    <span class="text-xs text-gray-400">Sin imagen</span>
                                </div>
                            @endif

                            <label class="block text-xs font-semibold text-gray-600 mb-1">
                                {{ $imgUrl ? 'Reemplazar imagen (opcional)' : 'Subir imagen' }}
                            </label>
                            <input type="file" name="{{ $field }}" accept="image/*"
                                class="w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-xs text-gray-500 mt-1">JPEG, PNG, JPG, GIF (Max 2MB)</p>
                        </div>
                    @endforeach
                </div>

                <!-- Estatus -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Estatus del Registro</label>
                    <select name="estatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="pendiente" {{ old('estatus', $registro->estatus) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="aprobado" {{ old('estatus', $registro->estatus) == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                        <option value="rechazado" {{ old('estatus', $registro->estatus) == 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                        <option value="procesando" {{ old('estatus', $registro->estatus) == 'procesando' ? 'selected' : '' }}>Procesando</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('adminGe.index') }}" class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg transition-colors">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                Guardar Cambios
            </button>
        </div>
    </form>
</div>

{{-- ===================== Script de ubicación encadenada ===================== --}}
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