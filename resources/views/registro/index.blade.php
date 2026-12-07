@extends('layouts.registro')

@section('content')

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            text: "'{{ session('mensaje') }}'",
            showConfirmButton: true,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#4f46e5',
            timer: 3000,
            timerProgressBar: true,
            background: '#111827',
            color: '#f3f4f6',
            backdrop: `
                    rgba(0,0,0,0.4)
                    left top
                    no-repeat
                `,
            customClass: {
                title: 'text-2xl font-bold text-gray-800',
                htmlContainer: 'text-gray-600',
                confirmButton: 'px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-xl hover:shadow-lg transition-all'
            }
        });
    });
</script>@endif

<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            
        <div class="relative bg-gradient-to-r from-rose-800 to-rose-600 px-8 py-10 text-white text-center overflow-hidden">
    <h1 class="text-4xl font-extrabold tracking-tight mb-2">
        Gran Misión Venezuela Joven
    </h1>
    <p class="text-blue-100 text-lg font-medium mb-4">
        Vértice 2: <span class="italic text-white">"Vamos a trabajar"</span>
    </p>
    
    <div class="flex justify-center space-x-2">
        <span class="h-1 w-12 bg-yellow-400 rounded-full"></span>
        <span class="h-1 w-12 bg-blue-400 rounded-full"></span>
        <span class="h-1 w-12 bg-red-500 rounded-full"></span>
    </div>

    <div class="absolute bottom-1 right-2 ">
        <img src="{{ asset('img/logo5.png') }}" alt="Logo Venezuela Joven" class="h-28 w-auto brightness-0 invert opacity-80">
    </div>
</div>

            <div class="p-8">
                @if(session('success'))
                    <div class="mb-8 flex items-center bg-green-50 border-l-4 border-green-500 p-4 rounded-md">
                        <svg class="h-6 w-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <p class="text-green-700 font-semibold">{{ session('success') }}</p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-8 flex items-center bg-red-50 border-l-4 border-red-500 p-4 rounded-md">
                        <svg class="h-6 w-6 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-red-700 font-semibold">{{ session('error') }}</p>
                    </div>
                @endif

                <form action="{{ route('registro.store') }}" method="POST" id="registroForm" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <div>
                        <div class="flex items-center mb-6">
                            <span class="flex items-center justify-center bg-blue-100 text-blue-800 w-8 h-8 rounded-full font-bold mr-3">1</span>
                            <h3 class="text-xl font-bold text-gray-800">Información Personal</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Nombre Completo</label>
                                <input type="text" name="nombre" value="{{ old('nombre') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white" placeholder="Ej. Juan Pérez" maxlength="30" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '')">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Género</label>
                                <select name="genero" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white">
                                    <option value="">Seleccione género...</option>
                                    <option value="F" {{ old('genero') == 'F' ? 'selected' : '' }}>Femenino</option>
                                    <option value="M" {{ old('genero') == 'M' ? 'selected' : '' }}>Masculino</option>
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Nacionalidad</label>
                                <select name="nacionalidad" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white">
                                    <option value="">Seleccione nacionalidad...</option>
                                    <option value="V" {{ old('nacionalidad') == 'V' ? 'selected' : '' }}>Venezolano</option>
                                    <option value="E" {{ old('nacionalidad') == 'E' ? 'selected' : '' }}>Extranjero</option>
                                </select>
                            </div>
                            
                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Cédula de Identidad</label>
                                <input type="text" name="cedula" value="{{ old('cedula') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white" placeholder="00.000.000" oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="8">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Teléfono de Contacto</label>
                                <input type="tel" name="telefono" value="{{ old('telefono') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white" placeholder="0412-0000000" oninput="validatePhone(this)" maxlength="11">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Correo Electrónico</label>
                                <input type="email" name="correo" value="{{ old('correo') }}" maxlength="30" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white" placeholder="usuario@gmail.com">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Edad</label>
                                <input type="number" name="edad" id="edad" value="{{ old('edad') }}" required readonly class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-100 cursor-not-allowed" placeholder="Se calcula automáticamente">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Fecha de Nacimiento</label>
                                <input type="date" name="fecha" id="fechaNacimiento" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100">
                        <div class="flex items-center mb-6">
                            <span class="flex items-center justify-center bg-blue-100 text-blue-800 w-8 h-8 rounded-full font-bold mr-3">2</span>
                            <h3 class="text-xl font-bold text-gray-800">Ubicación Geográfica</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Estado</label>
                                <select name="estado" id="estadoSelect" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white">
                                    <option value="">Seleccione un estado...</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Municipio</label>
                                <select name="municipio" id="municipioSelect" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white" disabled>
                                    <option value="">Primero seleccione un estado...</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Parroquia</label>
                                <select name="parroquia" id="parroquiaSelect" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white" disabled>
                                    <option value="">Primero seleccione un municipio...</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wider">Comuna o Consejo Comunal</label>
                                <select name="comuna" id="comunaSelect" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white" disabled>
                                    <option value="">Primero seleccione una parroquia...</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100">
                        <div class="flex items-center mb-6">
                            <span class="flex items-center justify-center bg-blue-100 text-blue-800 w-8 h-8 rounded-full font-bold mr-3">3</span>
                            <h3 class="text-xl font-bold text-gray-800 text-blue-800">Programa al que Desea Afiliarse</h3>
                        </div>
                        <div class="space-y-1">
                            <select name="programa" id="programa" required class="w-full px-4 py-3 border-2 border-blue-100 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all outline-none cursor-pointer font-medium text-gray-700">
                                <option value="">Seleccione un programa...</option>
                                <option value="CONUCO JOVEN">1."Manos Al Campo"</option>
                                <option value="EMPRENDER JUNTOS">2. Crear y Crecer</option>
                                <option value="OFICIOS EMERGENTES">3. Ocupaciones Emergentes</option>
                                <option value="MI PRIMERA CHAMBA">4. Prácticas Profesionales</option>
                                
                            </select>
                        </div>
                    </div>

                    <div id="camposDinamicos" class="transition-all duration-500 ease-in-out"></div>

                    <div class="pt-10">
                        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-extrabold py-4 px-6 rounded-2xl shadow-lg hover:shadow-blue-200 transition-all transform hover:-translate-y-1 flex items-center justify-center text-lg uppercase tracking-widest">
                            Finalizar Registro
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <p class="text-center mt-6 text-gray-500 text-sm">
            © {{ date('Y') }} Gran Misión Venezuela Joven "Vertice 2" - Todos los derechos reservados.
        </p>
    </div>
</div>

<script>
    // Variable global para almacenar los datos de ubicación
    let ubicacionData = null;

    // Función para cargar el archivo JSON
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
                text: 'No se pudieron cargar los datos de ubicación. Por favor recargue la página.',
                confirmButtonColor: '#4f46e5'
            });
        }
    }

    // Función para cargar los estados en el select
    function cargarEstados() {
        const estadoSelect = document.getElementById('estadoSelect');
        if (!ubicacionData || !ubicacionData.estados) return;
        
        estadoSelect.innerHTML = '<option value="">Seleccione un estado...</option>';
        
        ubicacionData.estados.forEach(estado => {
            const option = document.createElement('option');
            option.value = estado.id;
            option.textContent = estado.nombre;
            option.setAttribute('data-nombre', estado.nombre);
            estadoSelect.appendChild(option);
        });
        
        // Restaurar valor seleccionado si existe old data
        const oldEstado = '{{ old("estado") }}';
        if (oldEstado) {
            estadoSelect.value = oldEstado;
            if (oldEstado) cargarMunicipios();
        }
    }

    // Función para cargar municipios basado en el estado seleccionado
    function cargarMunicipios() {
        const estadoSelect = document.getElementById('estadoSelect');
        const municipioSelect = document.getElementById('municipioSelect');
        const estadoId = estadoSelect.value;
        
        municipioSelect.innerHTML = '<option value="">Seleccione un municipio...</option>';
        municipioSelect.disabled = true;
        
        // Resetear parroquia y comuna
        document.getElementById('parroquiaSelect').innerHTML = '<option value="">Primero seleccione un municipio...</option>';
        document.getElementById('parroquiaSelect').disabled = true;
        document.getElementById('comunaSelect').innerHTML = '<option value="">Primero seleccione una parroquia...</option>';
        document.getElementById('comunaSelect').disabled = true;
        
        if (!estadoId || !ubicacionData || !ubicacionData.detalles) return;
        
        const detalleEstado = ubicacionData.detalles[estadoId];
        if (!detalleEstado || !detalleEstado.municipios) return;
        
        municipioSelect.disabled = false;
        
        detalleEstado.municipios.forEach(municipio => {
            const option = document.createElement('option');
            option.value = municipio.id;
            option.textContent = municipio.nombre;
            option.setAttribute('data-nombre', municipio.nombre);
            municipioSelect.appendChild(option);
        });
        
        // Restaurar valor seleccionado si existe old data
        const oldMunicipio = '{{ old("municipio") }}';
        if (oldMunicipio) {
            municipioSelect.value = oldMunicipio;
            if (oldMunicipio) cargarParroquias();
        }
    }

    // Función para cargar parroquias basado en el municipio seleccionado
    function cargarParroquias() {
        const estadoSelect = document.getElementById('estadoSelect');
        const municipioSelect = document.getElementById('municipioSelect');
        const parroquiaSelect = document.getElementById('parroquiaSelect');
        const estadoId = estadoSelect.value;
        const municipioId = municipioSelect.value;
        
        parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia...</option>';
        parroquiaSelect.disabled = true;
        
        // Resetear comuna
        document.getElementById('comunaSelect').innerHTML = '<option value="">Primero seleccione una parroquia...</option>';
        document.getElementById('comunaSelect').disabled = true;
        
        if (!estadoId || !municipioId || !ubicacionData || !ubicacionData.detalles) return;
        
        const detalleEstado = ubicacionData.detalles[estadoId];
        if (!detalleEstado || !detalleEstado.municipios) return;
        
        const municipio = detalleEstado.municipios.find(m => m.id == municipioId);
        if (!municipio || !municipio.parroquias) return;
        
        parroquiaSelect.disabled = false;
        
        municipio.parroquias.forEach(parroquia => {
            const option = document.createElement('option');
            option.value = parroquia.id;
            option.textContent = parroquia.nombre;
            option.setAttribute('data-nombre', parroquia.nombre);
            parroquiaSelect.appendChild(option);
        });
        
        // Restaurar valor seleccionado si existe old data
        const oldParroquia = '{{ old("parroquia") }}';
        if (oldParroquia) {
            parroquiaSelect.value = oldParroquia;
            if (oldParroquia) cargarComunas();
        }
    }

    // Función para cargar comunas basado en la parroquia seleccionada
    function cargarComunas() {
        const estadoSelect = document.getElementById('estadoSelect');
        const municipioSelect = document.getElementById('municipioSelect');
        const parroquiaSelect = document.getElementById('parroquiaSelect');
        const comunaSelect = document.getElementById('comunaSelect');
        const estadoId = estadoSelect.value;
        const municipioId = municipioSelect.value;
        const parroquiaId = parroquiaSelect.value;
        
        comunaSelect.innerHTML = '<option value="">Seleccione una comuna...</option>';
        comunaSelect.disabled = true;
        
        if (!estadoId || !municipioId || !parroquiaId || !ubicacionData || !ubicacionData.detalles) return;
        
        const detalleEstado = ubicacionData.detalles[estadoId];
        if (!detalleEstado || !detalleEstado.municipios) return;
        
        const municipio = detalleEstado.municipios.find(m => m.id == municipioId);
        if (!municipio || !municipio.parroquias) return;
        
        const parroquia = municipio.parroquias.find(p => p.id == parroquiaId);
        if (!parroquia || !parroquia.comunas) return;
        
        comunaSelect.disabled = false;
        
        parroquia.comunas.forEach(comuna => {
            const option = document.createElement('option');
            option.value = comuna.id;
            option.textContent = comuna.nombre;
            comunaSelect.appendChild(option);
        });
        
        // Restaurar valor seleccionado si existe old data
        const oldComuna = '{{ old("comuna") }}';
        if (oldComuna) {
            comunaSelect.value = oldComuna;
        }
    }

    // Eventos de cambio
    document.getElementById('estadoSelect').addEventListener('change', cargarMunicipios);
    document.getElementById('municipioSelect').addEventListener('change', cargarParroquias);
    document.getElementById('parroquiaSelect').addEventListener('change', cargarComunas);
    document.getElementById('comunaSelect').addEventListener('change', function() {});

    // Función para calcular edad desde fecha de nacimiento
    function calcularEdad(fechaNacimiento) {
        const hoy = new Date();
        const nacimiento = new Date(fechaNacimiento);
        let edad = hoy.getFullYear() - nacimiento.getFullYear();
        const mes = hoy.getMonth() - nacimiento.getMonth();
        
        if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
            edad--;
        }
        
        return edad;
    }

    // Evento para calcular edad automáticamente
    const fechaNacimientoInput = document.getElementById('fechaNacimiento');
    const edadInput = document.getElementById('edad');
    
    if (fechaNacimientoInput && edadInput) {
        fechaNacimientoInput.addEventListener('change', function() {
            if (this.value) {
                const edadCalculada = calcularEdad(this.value);
                edadInput.value = edadCalculada;
                
                // Validación básica
                if (edadCalculada < 15) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Edad no válida',
                        text: 'Debes tener al menos 15 años para registrarte',
                        confirmButtonColor: '#4f46e5'
                    });
                    edadInput.value = '';
                } else if (edadCalculada > 120) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Edad no válida',
                        text: 'Por favor verifica tu fecha de nacimiento',
                        confirmButtonColor: '#4f46e5'
                    });
                    edadInput.value = '';
                }
            } else {
                edadInput.value = '';
            }
        });
    }

    const programaSelect = document.getElementById('programa');
    const camposDinamicos = document.getElementById('camposDinamicos');
    
    const inputClass = "w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white transition-all";
    const labelClass = "block text-sm font-bold text-gray-700 uppercase mb-2";
    const sectionClass = "mt-8 p-6 bg-blue-50 rounded-2xl border border-blue-100 space-y-4 animate-fadeIn";

    programaSelect.addEventListener('change', function() {
        const programa = this.value;
        camposDinamicos.innerHTML = '';
        
        if(programa === 'CONUCO JOVEN') {
            camposDinamicos.innerHTML = `
                <div class="${sectionClass}">
                    <h3 class="text-xl font-bold mb-4 text-blue-900 border-b border-blue-200 pb-2 flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg>
                        "Manos Al Campo"
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="${labelClass}"> Nombre de su Unidad de Producción Agrícola</label>
                            <input type="text" name="nombre_unidad" class="${inputClass}">
                        </div>
                        <div>
                            <label class="${labelClass}">Tenencia de la tierra</label>
                            <select name="tenencia_tierra" class="${inputClass}">
                                <option value="">Seleccione...</option>
                                <option value="propia">Propia</option>
                                <option value="arrendada">Arrendada</option>
                                <option value="comodato">Comodato</option>
                                <option value="adjudicacion">Adjudicación</option>
                                <option value="ocupacion">Ocupación de hecho</option>
                                <option value="otros">Otros</option>
                            </select>
                        </div>
                        <div>
                            <label class="${labelClass}">Hectáreas (Ha)</label>
                            <input type="text" name="hectareas" class="${inputClass}">
                        </div>
                        <div>
                            <label class="${labelClass}">Vocación productiva</label>
                            <select name="vocacion" class="${inputClass}">
                                <option value="vegetal">Producción Vegetal</option>
                                <option value="animal">Producción Animal</option>
                                <option value="mixta">Mixta</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="${labelClass}">Cantidad de trabajadores</label>
                        <input type="number" name="cantidad_personas" class="${inputClass}">
                    </div>
                    <div>
                        <label class="${labelClass}">Rubros principales</label>
                        <textarea name="rubros" rows="2" class="${inputClass}" placeholder="Ej. Maíz, Caraotas..."></textarea>
                    </div>
                    <div>
                        <label class="${labelClass}">Producción (Ton, cestas, sacos, etc)</label>
                        <input type="text" name="cantidad_produccion" class="${inputClass}">
                    </div>
                    <div>
                        <label class="${labelClass}">¿Posee proyecto presentado?</label>
                        <select name="tiene_proyecto" class="${inputClass}">
                            <option value="si">Sí</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <div>
                        <label class="${labelClass}">Pilar de acompañamiento requerido</label>
                        <select name="pilar_acompanamiento" class="${inputClass}">
                            <option value="entrega tierras">Orientación y acompañamiento en entrega de tierras</option>
                            <option value="formativo tecnico">Acompañamiento formativo y técnico</option>
                            <option value="dotacion financiamiento">Dotación y financiamiento</option>
                            <option value="distribucion logistica">Distribución, logística y comercialización</option>
                            <option value="otros">Otros</option>
                        </select>
                    </div>
                    <div>
                        <label class="${labelClass}">Breve descripción del requerimiento</label>
                        <textarea name="requerimiento" rows="3" class="${inputClass}"></textarea>
                    </div>
                </div>
            `;
        }
        else if(programa === 'EMPRENDER JUNTOS') {
            camposDinamicos.innerHTML = `
                <div class="${sectionClass}">
                    <h3 class="text-xl font-bold mb-4 text-blue-900 border-b border-blue-200 pb-2 flex items-center">
                        Crear y Crecer
                    </h3>
                    <div>
                        <label class="${labelClass}">Nombre del emprendimiento</label>
                        <input type="text" name="nombre_emprendimiento" class="${inputClass}">
                    </div>
                    <div>
                        <label class="${labelClass}">Actividad económica</label>
                        <textarea name="actividad_economica" rows="2" class="${inputClass}"></textarea>
                    </div>
                    <div>
                        <label class="${labelClass}">Forma de comercialización</label>
                        <select name="comercializacion" class="${inputClass}">
                            <option value="redes_sociales">Redes sociales</option>
                            <option value="local_fisico">Local físico</option>
                            <option value="otros">Otros</option>
                        </select>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-blue-100">
                        <label class="${labelClass}">Documentos actuales (Seleccione):</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center text-sm"><input type="checkbox" name="documentos[]" value="acta_constitutiva" class="mr-2"> Acta constitutiva</label>
                            <label class="flex items-center text-sm"><input type="checkbox" name="documentos[]" value="registro_mercantil" class="mr-2"> Registro mercantil</label>
                            <label class="flex items-center text-sm"><input type="checkbox" name="documentos[]" value="rif" class="mr-2"> RIF</label>
                            <label class="flex items-center text-sm"><input type="checkbox" name="documentos[]" value="permisos_sanitarios" class="mr-2"> Permisos sanitarios</label>
                            <label class="flex items-center text-sm"><input type="checkbox" name="documentos[]" value="inces" class="mr-2">Inces</label>
                            <label class="flex items-center text-sm"><input type="checkbox" name="documentos[]" value="otros" class="mr-2"> Otros</label>
                            <label class="flex items-center text-sm"><input type="checkbox" name="documentos[]" value="ninguno" class="mr-2">Ninguno</label>
                        </div>
                    </div>
                    <div>
                        <label class="${labelClass}">¿Registrado en Plataforma Emprender Juntos?</label>
                        <select name="registrado_plataforma" class="${inputClass}">
                            <option value="si">Sí</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <div>
                        <label class="${labelClass}">Pilar requerido</label>
                        <select name="pilar_emprender" class="${inputClass}">
                            <option value="formacion">Formación</option>
                            <option value="formalizacion">Formalización</option>
                            <option value="financiamiento">Financiamiento</option>
                            <option value="feria">Feria</option>
                        </select>
                    </div>
                    <div>
                        <label class="${labelClass}">Descripción del requerimiento</label>
                        <textarea name="requerimiento_emprender" rows="3" class="${inputClass}"></textarea>
                    </div>
                </div>
            `;
        }
        else if(programa === 'OFICIOS EMERGENTES') {
            camposDinamicos.innerHTML = `
                <div class="${sectionClass}">
                    <h3 class="text-xl font-bold mb-4 text-blue-900 border-b border-blue-200 pb-2">Ocupaciones Emergentes</h3>
                    <div>
                        <label class="${labelClass}">Ocupación u Oficio</label>
                        <select name="ocupacion" id="ocupacion" class="${inputClass}">
                            <option value="barberia">Barbería</option>
                            <option value="delivery">Deliverys</option>
                            <option value="community_manager">Community Manager</option>
                            <option value="ecommerce">E-commerce</option>
                            <option value="tecnologico">Emprendimientos Tecnológicos</option>
                            <option value="freelance">Freelance</option>
                            <option value="mecanico">Mecánicos</option>
                            <option value="otros_oficios">Otros</option>
                        </select>
                    </div>
                    <div id="otroOficioDiv" style="display:none;" class="animate-fadeIn">
                        <label class="${labelClass}">Especifique su oficio</label>
                        <input type="text" name="otro_oficio" class="${inputClass}">
                    </div>
                    <div>
                        <label class="${labelClass}">Años de experiencia</label>
                        <input type="number" name="experiencia" class="${inputClass}">
                    </div>
                    <div>
                        <label class="${labelClass}">¿Posee certificación?</label>
                        <select name="certificacion" class="${inputClass}">
                            <option value="si">Sí</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <div>
                        <label class="${labelClass}">Pilar de acompañamiento</label>
                        <select name="pilar_oficios" class="${inputClass}">
                            <option value="agremiacion">Agremiación</option>
                            <option value="certificacion_oficio">Certificación</option>
                            <option value="financiamiento_oficio">Financiamiento</option>
                            <option value="otros_oficios_pilar">Otros</option>
                        </select>
                    </div>
                    <div>
                        <label class="${labelClass}">Descripción del requerimiento</label>
                        <textarea name="requerimiento_oficios" rows="3" class="${inputClass}"></textarea>
                    </div>
                </div>
            `;
            
            const ocupacionSelect = document.getElementById('ocupacion');
            if(ocupacionSelect) {
                ocupacionSelect.addEventListener('change', function() {
                    const otroDiv = document.getElementById('otroOficioDiv');
                    if(otroDiv) otroDiv.style.display = this.value === 'otros_oficios' ? 'block' : 'none';
                });
            }
        }
        else if(programa === 'MI PRIMERA CHAMBA') {
            camposDinamicos.innerHTML = `
                <div class="${sectionClass}">
                    <h3 class="text-xl font-bold mb-4 text-blue-900 border-b border-blue-200 pb-2 flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                        Prácticas Profesionales
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="${labelClass}">¿Posee experiencia laboral?</label>
                            <select name="experiencia_laboral" class="${inputClass}">
                                <option value="si">Sí</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                        <div>
                            <label class="${labelClass}">Nivel de instrucción</label>
                            <select name="nivel_instruccion" class="${inputClass}">
                                <option value="bachiller">Bachiller</option>
                                <option value="tecnico">TSU</option>
                                <option value="licenciado">Licenciado / Ing</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="${labelClass}">Área de interés para vacante de pasantía</label>
                        <select name="area_interes" id="areaInteres" class="${inputClass}">
                            <option value="administrativo">Administrativo</option>
                            <option value="tecnologia">Tecnología</option>
                            <option value="comunicacion">Comunicación</option>
                            <option value="otros_interes">Otros</option>
                        </select>
                    </div>
                    <div id="otroInteresDiv" style="display:none;" class="animate-fadeIn">
                        <label class="${labelClass}">Especifique área</label>
                        <input type="text" name="otro_interes" class="${inputClass}">
                    </div>
                    <div>
                        <label class="${labelClass}">Descripción de Competencia y Habilidades</label>
                        <textarea name="Hablilidades_competencia" rows="3" class="${inputClass}"></textarea>
                    </div>
                    <div>
                        <label class="${labelClass}">Síntesis Curricular (PDF/DOCX)</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-blue-300 border-dashed rounded-xl bg-white">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-blue-400" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                <div class="flex text-sm text-gray-600 text-center">
                                    <input type="file" name="sintesis_curricular" accept=".pdf,.doc,.docx" class="cursor-pointer font-medium text-blue-600 hover:text-blue-500">
                                </div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-tight">PDF o Word hasta 2MB</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            const areaInteresSelect = document.getElementById('areaInteres');
            if(areaInteresSelect) {
                areaInteresSelect.addEventListener('change', function() {
                    const otroDiv = document.getElementById('otroInteresDiv');
                    if(otroDiv) otroDiv.style.display = this.value === 'otros_interes' ? 'block' : 'none';
                });
            }
        }
    });

    function validatePhone(input){
        let val = input.value.replace(/\D/g, ''); 
        const prefixes = ['0412', '0414', '0416', '0422', '0424', '0426'];

        for (let i = 0; i < val.length && i < 4; i++) {
            const currentSubstr = val.substring(0, i + 1);
            const isValidStart = prefixes.some(p => p.startsWith(currentSubstr));
            if (!isValidStart) {
                val = val.substring(0, i);
                break; 
            }
        }
        input.value = val;
    }

    // Inicializar carga de datos
    cargarUbicacionData();
</script>

<style>
   @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn {
        animation: fadeIn 0.4s ease-out forwards;
    }
</style>
@endsection