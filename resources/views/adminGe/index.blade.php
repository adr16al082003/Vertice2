@extends('layouts.primero')

@section('content')

@if(session('mensaje'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            text: "{{ session('mensaje') }}",
            showConfirmButton: true,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#4f46e5',
            timer: 3000,
            timerProgressBar: true,
            background: '#111827',
            color: '#f3f4f6',
            backdrop: `rgba(0,0,0,0.4) left top no-repeat`,
            customClass: {
                title: 'text-2xl font-bold text-gray-800',
                htmlContainer: 'text-gray-600',
                confirmButton: 'px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-xl hover:shadow-lg transition-all'
            }
        });
    });
</script>
@endif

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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('.form-eliminar');

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const participantName = this.dataset.participantName;

                Swal.fire({
                    title: '¿Eliminar registro?',
                    html: `
                        <div class="text-center">
                            <p class="text-gray-300 mb-2">Estás a punto de eliminar el registro de:</p>
                            <p class="text-white font-bold text-lg">${participantName}</p>
                            <p class="text-gray-400 text-sm mt-4">Esta acción es permanente y no se puede deshacer.</p>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    background: '#111827',
                    color: '#f3f4f6',
                    reverseButtons: true,
                    customClass: {
                        title: 'text-white font-bold text-xl',
                        htmlContainer: 'text-gray-300',
                        confirmButton: 'px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-all',
                        cancelButton: 'px-6 py-2.5 bg-gray-700 hover:bg-gray-600 text-gray-200 font-medium rounded-xl transition-all'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    });
</script>

<div class="container mx-auto px-4 py-6">
    <!-- Cabecera de la sección -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Panel de Administración</h1>
            <p class="text-sm text-gray-600 mt-1">Gestión de participantes - INJ</p>
        </div>
    </div>

    @php
    $totalRegistros = $registros->count();
    $programaNombre = 'Registros INJ';
    @endphp

    <!-- Contenedor para la tabla DataTable -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200 mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ $programaNombre }}
                </h2>
                <span class="ml-2 px-2.5 py-0.5 bg-indigo-100 text-indigo-800 text-xs font-medium rounded-full">
                    Total: {{ $totalRegistros }}
                </span>
            </div>
        </div>

        <!-- DataTable con estilos Tailwind -->
        <div class="p-6">
            <table id="tabla-inj" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nro</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nacionalidad</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cédula</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teléfono</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Correo</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Edad</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Municipio</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parroquia</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Comuna</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estatus</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($registros as $registro)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $loop->iteration }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center">
                                {{ \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                    <span class="text-indigo-600 font-medium text-sm">
                                        {{ substr($registro->nombre, 0, 2) }}
                                    </span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $registro->nombre }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            @if($registro->nacionalidad == 'V')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Venezolano
                            </span>
                            @elseif($registro->nacionalidad == 'E')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                Extranjero
                            </span>
                            @else
                            <span class="text-gray-400">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                {{ $registro->cedula }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                {{ $registro->telefono ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <a href="mailto:{{ $registro->correo }}" class="text-blue-600 hover:text-blue-800 hover:underline">
                                    {{ $registro->correo }}
                                </a>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                {{ $registro->edad }} años
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 estado-nombre" data-estado="{{ $registro->estado }}">
                            {{ $registro->estado }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 municipio-nombre" data-estado="{{ $registro->estado }}" data-municipio="{{ $registro->municipio }}">
                            {{ $registro->municipio }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 parroquia-nombre" data-estado="{{ $registro->estado }}" data-municipio="{{ $registro->municipio }}" data-parroquia="{{ $registro->parroquia }}">
                            {{ $registro->parroquia }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 max-w-xs truncate comuna-nombre" data-estado="{{ $registro->estado }}" data-municipio="{{ $registro->municipio }}" data-parroquia="{{ $registro->parroquia }}" data-comuna="{{ $registro->comuna }}">
                            {{ $registro->comuna }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            @if($registro->tipo)
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                {{ $registro->tipo }}
                            </span>
                            @else
                            <span class="text-gray-400">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            @if($registro->estatus == 'aprobado')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Aprobado
                            </span>
                            @elseif($registro->estatus == 'pendiente')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Pendiente
                            </span>
                            @elseif($registro->estatus == 'rechazado')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Rechazado
                            </span>
                            @elseif($registro->estatus == 'procesando')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                Procesando
                            </span>
                            @else
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                {{ $registro->estatus ?? 'N/A' }}
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('adminGe.show', $registro->id) }}" class="inline-flex items-center p-2.5 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors duration-200" title="Ver detalles">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>

                                <a href="{{ route('adminGe.edit', $registro->id) }}" class="inline-flex items-center p-2.5 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition-colors duration-200" title="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>

                                <form action="{{ route('adminGe.destroy', $registro->id) }}" method="POST" class="form-eliminar inline" data-participant-name="{{ $registro->nombre }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center p-2.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors duration-200" title="Eliminar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <script>
                $(function() {
                    $("#tabla-inj").DataTable({
                        "responsive": true,
                        "lengthChange": true,
                        "autoWidth": false,
                        "scrollX": true,
                        "dom": "<'mb-4'<'flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4'B><'mt-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4'f>>" +
                            "<'overflow-x-auto'tr>" +
                            "<'mt-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4'<'text-sm text-gray-700'i><'pagination'p>>",

                        "language": {
                            "responsive": true,
                            "emptyTable": "No hay información disponible",
                            "info": "Mostrando _START_ a _END_ de _TOTAL_ REGISTROS",
                            "infoEmpty": "Mostrando 0 a 0 de 0 Registros",
                            "infoFiltered": "(filtrado de _MAX_ registros totales)",
                            "lengthMenu": "Mostrar _MENU_ Registros",
                            "loadingRecords": "Cargando...",
                            "processing": "Procesando...",
                            "search": "Buscar:",
                            "pageLength": 10,
                            "lengthChange": true,
                            "zeroRecords": "No se encontraron resultados",
                            "paginate": {
                                "first": "Primero",
                                "last": "Último",
                                "next": "Siguiente",
                                "previous": "Anterior"
                            }
                        },
                        "initComplete": function() {
                            $('.dataTables_filter input').addClass('px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500');
                            $('.dataTables_filter label').addClass('text-sm text-gray-700');
                            $('.dataTables_length select').addClass('px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 mx-2');
                            $('.dataTables_length label').addClass('text-sm text-gray-700');
                            $('.pagination').addClass('flex items-center space-x-2');
                            $('.paginate_button').addClass('px-3 py-1 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors duration-200');
                            $('.paginate_button.current').addClass('bg-indigo-600 text-white hover:bg-indigo-700 border-indigo-600');
                        }
                    });
                });
            </script>
        </div>
    </div>
</div>

<!-- Script para traducir IDs a nombres en la tabla -->
<script>
    document.addEventListener('DOMContentLoaded', async function() {
        try {
            const response = await fetch('{{ asset("json/venezuela.json") }}');
            const data = await response.json();

            if (!data.estados || !data.detalles) return;

            // Función auxiliar para obtener nombres
            function getNombres(estadoId, municipioId, parroquiaId, comunaId) {
                let estadoNombre = estadoId;
                let municipioNombre = municipioId;
                let parroquiaNombre = parroquiaId;
                let comunaNombre = comunaId;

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
                return { estadoNombre, municipioNombre, parroquiaNombre, comunaNombre };
            }

            // Actualizar celdas de estado
            document.querySelectorAll('.estado-nombre').forEach(celda => {
                const estadoId = celda.dataset.estado;
                const { estadoNombre } = getNombres(estadoId, null, null, null);
                celda.textContent = estadoNombre;
            });

            // Actualizar celdas de municipio
            document.querySelectorAll('.municipio-nombre').forEach(celda => {
                const estadoId = celda.dataset.estado;
                const municipioId = celda.dataset.municipio;
                const { municipioNombre } = getNombres(estadoId, municipioId, null, null);
                celda.textContent = municipioNombre;
            });

            // Actualizar celdas de parroquia
            document.querySelectorAll('.parroquia-nombre').forEach(celda => {
                const estadoId = celda.dataset.estado;
                const municipioId = celda.dataset.municipio;
                const parroquiaId = celda.dataset.parroquia;
                const { parroquiaNombre } = getNombres(estadoId, municipioId, parroquiaId, null);
                celda.textContent = parroquiaNombre;
            });

            // Actualizar celdas de comuna
            document.querySelectorAll('.comuna-nombre').forEach(celda => {
                const estadoId = celda.dataset.estado;
                const municipioId = celda.dataset.municipio;
                const parroquiaId = celda.dataset.parroquia;
                const comunaId = celda.dataset.comuna;
                const { comunaNombre } = getNombres(estadoId, municipioId, parroquiaId, comunaId);
                celda.textContent = comunaNombre;
            });
        } catch (error) {
            console.error('Error al cargar los nombres de ubicación:', error);
        }
    });
</script>

<!-- Estilos adicionales para mejorar la apariencia -->
<style>
    .dataTables_wrapper {
        width: 100%;
    }

    .dataTables_filter {
        margin-bottom: 1rem;
    }

    .dataTables_length {
        margin-bottom: 1rem;
    }

    .paginate_button {
        cursor: pointer;
    }

    .paginate_button.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .dt-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    tr:hover td {
        background-color: rgba(243, 244, 246, 0.5);
    }

    @media (max-width: 640px) {
        .dt-buttons {
            flex-direction: column;
            width: 100%;
        }

        .dt-buttons button {
            width: 100%;
            margin-right: 0 !important;
            margin-bottom: 0.5rem;
        }

        .dataTables_filter input {
            width: 100%;
        }
    }
</style>
@endsection