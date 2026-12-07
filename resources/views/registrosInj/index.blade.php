@extends('layouts.inj')

@section('content')
<style>
    
</style>

<div class="form-container">
    <!-- Header con efecto neón -->
    <div class="neon-header px-8 py-5">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                Instituto Nacional de la Juventud
            </h1>
            <p class="text-blue-300 text-sm mt-1">
                <i class="fas fa-microchip mr-1"></i> Gerencia de Proyectos INJ 
            </p>
        </div>
        <div class="text-right">
            <div class="h-12 w-auto bg-blue-500/20 rounded-lg flex items-center justify-center border border-blue-500/50 px-3">
                <img src="{{ asset('img/inj.jpg') }}" alt="Logo INJ" class="h-10 w-auto object-contain">
            </div>
        </div>
    </div>
</div>

    <!-- Formulario -->
    <form action="{{ route('registrosInj.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
        @csrf

        <!-- Campos ocultos para mantener los valores de ubicación -->
@if(old('estado'))
    <input type="hidden" name="old_estado" value="{{ old('estado') }}">
@endif
@if(old('municipio'))
    <input type="hidden" name="old_municipio" value="{{ old('municipio') }}">
@endif
@if(old('parroquia'))
    <input type="hidden" name="old_parroquia" value="{{ old('parroquia') }}">
@endif
@if(old('comuna'))
    <input type="hidden" name="old_comuna" value="{{ old('comuna') }}">
@endif

        <!-- Mostrar errores -->
        @if($errors->any())
            <div class="mb-6 bg-red-900/50 border-l-4 border-red-500 p-4 rounded backdrop-blur-sm">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-400 mr-2"></i>
                    <strong class="text-red-300">Errores en el formulario:</strong>
                </div>
                <ul class="mt-2 list-disc list-inside text-red-300 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Sección 1: Datos Personales -->
        <div class="section-card">
            <div class="flex items-center gap-2 mb-4">
                <i class="fas fa-user-astronaut text-blue-400 text-xl"></i>
                <h3 class="section-title text-white">Datos Personales</h3>
            </div>
            
            <div class="form-grid">
                <!-- Nombre -->
                <div class="input-icon-dark">
                    <i class="fas fa-user"></i>
                    <label class="glow-label">Nombre Completo <span class="text-red-400">*</span></label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" required
                        class="dark-input w-full px-10 py-2.5 rounded-lg" autocomplete="off"
                        placeholder="Nombres y Apellidos">
                </div>
                
                <!-- Nacionalidad -->
                <div class="input-icon-dark">
                    <i class="fas fa-globe-americas"></i>
                    <label class="glow-label">Nacionalidad <span class="text-red-400">*</span></label>
                    <select name="nacionalidad" required class="dark-select w-full px-10 py-2.5 rounded-lg">
                        <option value="">Seleccionar</option>
                        <option value="V" {{ old('nacionalidad') == 'V' ? 'selected' : '' }}>Venezolana</option>
                        <option value="E" {{ old('nacionalidad') == 'E' ? 'selected' : '' }}>Extranjera</option>
                    </select>
                </div>
                
                <!-- Cédula -->
                <div class="input-icon-dark">
                    <i class="fas fa-id-card"></i>
                    <label class="glow-label">Cédula <span class="text-red-400">*</span></label>
                    <input type="text" name="cedula" value="{{ old('cedula') }}" required
                        class="dark-input w-full px-10 py-2.5 rounded-lg" autocomplete="off"
                        placeholder="Número de Cédula">
                </div>
                
                <!-- Teléfono -->
                <div>
                    <label class="glow-label">Teléfono</label>
                    <div class="flex">
                        <div class="bg-blue-900/50 px-4 py-2.5 rounded-l-lg border border-r-0 border-blue-500/30 text-white" >
                            <i class="fas fa-phone text-blue-400"></i> +58
                        </div>
                        <input type="tel" name="telefono" value="{{ old('telefono') }}"
                            class="dark-input flex-1 px-3 py-2.5 rounded-r-lg" autocomplete="off"
                            placeholder="412-1234567">
                    </div>
                    <p class="text-xs text-blue-400 mt-1"><i class="fas fa-info-circle"></i> No ingresar el 0</p>
                </div>
                
                <!-- Correo -->
                <div class="input-icon-dark">
                    <i class="fas fa-envelope"></i>
                    <label class="glow-label">Correo Electrónico <span class="text-red-400">*</span></label>
                    <input type="email" name="correo" value="{{ old('correo') }}" required
                        class="dark-input w-full px-10 py-2.5 rounded-lg" autocomplete="off"
                        placeholder="correo@ejemplo.com">
                </div>
                
                <!-- Fecha Nacimiento y Edad en grid interno -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="input-icon-dark">
                        <i class="fas fa-calendar-alt"></i>
                        <label class="glow-label">Fecha Nac. <span class="text-red-400">*</span></label>
                        <input type="date" name="fecha" value="{{ old('fecha') }}" required
                            class="dark-input w-full px-10 py-2.5 rounded-lg">
                    </div>
                    <div class="input-icon-dark">
                        <i class="fas fa-hourglass-half"></i>
                        <label class="glow-label">Edad <span class="text-red-400">*</span></label>
                        <input type="text" name="edad" value="{{ old('edad') }}" required
                            class="dark-input w-full px-10 py-2.5 rounded-lg"
                            placeholder="Edad">
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección 2: Ubicación -->
        <div class="section-card">
            <div class="flex items-center gap-2 mb-4">
                <i class="fas fa-map-marker-alt text-blue-400 text-xl"></i>
                <h3 class="section-title text-white">Ubicación Geográfica</h3>
            </div>
            
            <div class="form-grid">
                <div class="input-icon-dark">
                    <i class="fas fa-map"></i>
                    <label class="glow-label">Estado <span class="text-red-400">*</span></label>
                    <select name="estado" id="estadoSelect" required class="dark-input w-full px-10 py-2.5 rounded-lg">
                                    <option value="">Seleccione un estado...</option>
                                </select>
                </div>
                
                <div class="input-icon-dark">
                    <i class="fas fa-city"></i>
                    <label class="glow-label">Municipio <span class="text-red-400">*</span></label>
                    <select name="municipio" id="municipioSelect" required class="dark-input w-full px-10 py-2.5 rounded-lg">
                                    <option value="">Primeo Seleccione un estado...</option>
                                </select>
                </div>
                
                <div class="input-icon-dark">
                    <i class="fas fa-church"></i>
                    <label class="glow-label">Parroquia <span class="text-red-400">*</span></label>
                    <select name="parroquia" id="parroquiaSelect" required class="dark-input w-full px-10 py-2.5 rounded-lg">
                                    <option value="">Primeo Seleccione un municipio...</option>
                                </select>
                </div>
                
                <div class="input-icon-dark">
                    <i class="fas fa-users"></i>
                    <label class="glow-label">Comuna <span class="text-red-400">*</span></label>
                    <select name="comuna" id="comunaSelect" required class="dark-input w-full px-10 py-2.5 rounded-lg">
                                    <option value="">Primeo Seleccione una parroquia...</option>
                                </select>
                </div>
            </div>
        </div>

        <!-- Sección 3: Documentación -->
        <div class="section-card">
            <div class="flex items-center gap-2 mb-4">
                <i class="fas fa-file-alt text-blue-400 text-xl"></i>
                <h3 class="section-title text-white">Proyecto</h3>
            </div>
            
            <div class="form-grid">
                <div class="input-icon-dark">
                    <i class="fas fa-file-signature"></i>
                    <label class="glow-label">Tipo de Proyecto <span class="text-red-400">*</span></label>
                    <select name="tipo" required class="dark-select w-full px-10 py-2.5 rounded-lg">
                        <option value="">Seleccionar</option>
                        <option value="Agricola" {{ old('tipo') == 'AGRICOLA' ? 'selected' : '' }}> Agricola</option>
                        <option value="Social" {{ old('tipo') == 'SOCIAL' ? 'selected' : '' }}>Social</option>
                        <option value="Tecnologico" {{ old('tipo') == 'TECNOLOGICO' ? 'selected' : '' }}>Tecnológico</option>
                        <option value="Innovacion" {{ old('tipo') == 'INNOVACION' ? 'selected' : '' }}>Innovación</option>
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label class="glow-label">Descripción <span class="text-red-400">*</span></label>
                    <textarea name="descripcion" rows="2" required
                        class="dark-input w-full px-3 py-2.5 rounded-lg resize-none" autocomplete="off"
                        placeholder="Describa el motivo de su registro...">{{ old('descripcion') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Sección 4: Archivos Multimedia -->
        <div class="section-card">
            <div class="flex items-center gap-2 mb-4">
                <i class="fas fa-images text-blue-400 text-xl"></i>
                <h3 class="section-title text-white">Archivos Multimedia</h3>
            </div>
            
            <div class="form-grid">
                <div>
                    <label class="glow-label">Imagen 1 <span class="text-red-400">*</span></label>
                    <div class="custom-file-input">
                        <input type="file" name="img1" accept="image/*" required class="hidden" id="img1">
                        <label for="img1" class="cursor-pointer flex items-center gap-2 justify-center">
                            <i class="fas fa-upload text-blue-400"></i>
                            <span class="text-sm text-gray-300">Seleccionar imagen</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">JPEG, PNG, JPG, GIF (Max 2MB)</p>
                </div>
                
                <div>
                    <label class="glow-label">Imagen 2 <span class="text-red-400">*</span></label>
                    <div class="custom-file-input">
                        <input type="file" name="img2" accept="image/*" required class="hidden" id="img2">
                        <label for="img2" class="cursor-pointer flex items-center gap-2 justify-center">
                            <i class="fas fa-upload text-blue-400"></i>
                            <span class="text-sm text-gray-300">Seleccionar imagen</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">JPEG, PNG, JPG, GIF (Max 2MB)</p>
                </div>
                
                <div class="md:col-span-2">
                    <label class="glow-label">Documentación Adicional</label>
                    <div class="custom-file-input">
                        <input type="file" name="documentacion" accept=".pdf,.doc,.docx" class="hidden" id="doc">
                        <label for="doc" class="cursor-pointer flex items-center gap-2 justify-center">
                            <i class="fas fa-file-pdf text-blue-400"></i>
                            <span class="text-sm text-gray-300">Seleccionar documento</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">PDF, DOC, DOCX (Max 5MB) - Opcional</p>
                </div>
            </div>
        </div>

        <!-- Botones de acción -->
        <div class="flex gap-3 justify-end mt-6">
            <button type="reset"
                class="bg-gray-700/50 text-gray-300 font-semibold px-8 py-2.5 rounded-lg hover:bg-gray-700 transition-all border border-gray-600">
                <i class="fas fa-eraser mr-2"></i>
                Limpiar
            </button>
            <button type="submit" 
                class="btn-primary text-white font-semibold px-8 py-2.5 rounded-lg">
                <i class="fas fa-paper-plane mr-2"></i>
                Registrar
            </button>
        </div>
    </form>
</div>

<script>
    // Esperar a que el DOM esté completamente cargado
    document.addEventListener('DOMContentLoaded', function() {
        // Variable global para almacenar los datos de ubicación
        let ubicacionData = null;

        // Calcular edad automáticamente
        const fechaInput = document.querySelector('input[name="fecha"]');
        if (fechaInput) {
            fechaInput.addEventListener('change', function() {
                const birthDate = new Date(this.value);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                
                if (age > 0 && age < 120) {
                    const edadInput = document.querySelector('input[name="edad"]');
                    if (edadInput) edadInput.value = age;
                }
            });
        }

        // Mostrar nombre de archivos
        document.getElementById('img1')?.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            if(fileName) {
                const span = this.parentElement.querySelector('span');
                if (span) {
                    span.innerHTML = `<i class="fas fa-check text-green-400"></i> ${fileName.substring(0, 20)}`;
                }
            }
        });
        
        document.getElementById('img2')?.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            if(fileName) {
                const span = this.parentElement.querySelector('span');
                if (span) {
                    span.innerHTML = `<i class="fas fa-check text-green-400"></i> ${fileName.substring(0, 20)}`;
                }
            }
        });
        
        document.getElementById('doc')?.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            if(fileName) {
                const span = this.parentElement.querySelector('span');
                if (span) {
                    span.innerHTML = `<i class="fas fa-check text-green-400"></i> ${fileName.substring(0, 20)}`;
                }
            }
            
        });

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
            if (!ubicacionData || !ubicacionData.estados || !estadoSelect) return;
            
            estadoSelect.innerHTML = '<option value="">Seleccione un estado...</option>';
            
            ubicacionData.estados.forEach(estado => {
                const option = document.createElement('option');
                option.value = estado.id;
                option.textContent = estado.nombre;
                option.setAttribute('data-nombre', estado.nombre);
                estadoSelect.appendChild(option);
            });
            
            // Restaurar valor seleccionado si existe old data
            const oldEstado = document.querySelector('input[name="old_estado"]')?.value || '';
            if (oldEstado) {
                estadoSelect.value = oldEstado;
                if (oldEstado) cargarMunicipios();
            }
        }

        // Función para cargar municipios basado en el estado seleccionado
        function cargarMunicipios() {
            const estadoSelect = document.getElementById('estadoSelect');
            const municipioSelect = document.getElementById('municipioSelect');
            const estadoId = estadoSelect?.value;
            
            if (!municipioSelect) return;
            
            municipioSelect.innerHTML = '<option value="">Seleccione un municipio...</option>';
            municipioSelect.disabled = true;
            
            // Resetear parroquia y comuna
            const parroquiaSelect = document.getElementById('parroquiaSelect');
            const comunaSelect = document.getElementById('comunaSelect');
            
            if (parroquiaSelect) {
                parroquiaSelect.innerHTML = '<option value="">Primero seleccione un municipio...</option>';
                parroquiaSelect.disabled = true;
            }
            
            if (comunaSelect) {
                comunaSelect.innerHTML = '<option value="">Primero seleccione una parroquia...</option>';
                comunaSelect.disabled = true;
            }
            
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
            const oldMunicipio = document.querySelector('input[name="old_municipio"]')?.value || '';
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
            const estadoId = estadoSelect?.value;
            const municipioId = municipioSelect?.value;
            
            if (!parroquiaSelect) return;
            
            parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia...</option>';
            parroquiaSelect.disabled = true;
            
            // Resetear comuna
            const comunaSelect = document.getElementById('comunaSelect');
            if (comunaSelect) {
                comunaSelect.innerHTML = '<option value="">Primero seleccione una parroquia...</option>';
                comunaSelect.disabled = true;
            }
            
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
            const oldParroquia = document.querySelector('input[name="old_parroquia"]')?.value || '';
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
            const estadoId = estadoSelect?.value;
            const municipioId = municipioSelect?.value;
            const parroquiaId = parroquiaSelect?.value;
            
            if (!comunaSelect) return;
            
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
            const oldComuna = document.querySelector('input[name="old_comuna"]')?.value || '';
            if (oldComuna) {
                comunaSelect.value = oldComuna;
            }
        }

        // Asignar eventos después de que los selects existan
        const estadoSelect = document.getElementById('estadoSelect');
        const municipioSelect = document.getElementById('municipioSelect');
        const parroquiaSelect = document.getElementById('parroquiaSelect');
        const comunaSelect = document.getElementById('comunaSelect');

        if (estadoSelect) {
            estadoSelect.addEventListener('change', cargarMunicipios);
        }
        
        if (municipioSelect) {
            municipioSelect.addEventListener('change', cargarParroquias);
        }
        
        if (parroquiaSelect) {
            parroquiaSelect.addEventListener('change', cargarComunas);
        }

        // Iniciar carga de datos de ubicación
        cargarUbicacionData();

        // Agregar validación antes de enviar el formulario
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Verificar que todos los campos requeridos estén llenos
                const requiredFields = this.querySelectorAll('[required]');
                let isValid = true;
                let firstInvalid = null;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        if (!firstInvalid) firstInvalid = field;
                        field.classList.add('border-red-500');
                    } else {
                        field.classList.remove('border-red-500');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    // Mostrar mensaje de error
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'mb-6 bg-red-900/50 border-l-4 border-red-500 p-4 rounded backdrop-blur-sm';
                    errorDiv.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-400 mr-2"></i>
                            <strong class="text-red-300">Por favor complete todos los campos requeridos</strong>
                        </div>
                    `;
                    
                    // Remover mensajes de error anteriores
                    const existingErrors = form.querySelectorAll('.bg-red-900\\/50');
                    existingErrors.forEach(el => el.remove());
                    
                    // Insertar el mensaje después del header
                    const header = form.querySelector('.neon-header');
                    if (header && header.nextSibling) {
                        form.insertBefore(errorDiv, header.nextSibling);
                    } else {
                        form.prepend(errorDiv);
                    }
                    
                    if (firstInvalid) {
                        firstInvalid.focus();
                    }
                }
            });
        }
    });
</script>
@endsection