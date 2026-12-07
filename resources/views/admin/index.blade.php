@extends('layouts.primero')

@section('content')
@if(session('mensaje'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            text: "'{{ session('mensaje') }}'",
            showConfirmButton: true,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#4f46e5',
            timer: 3000,
            timerProgressBar: true,
            background: '#111827', // gray-900
            color: '#f3f4f6', // texto blanco suave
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


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('.form-eliminar');

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const userName = this.dataset.userName;
                const userEmail = this.dataset.userEmail;

                Swal.fire({
                    title: '¿Eliminar usuario?',
                    html: `
                        <div class="text-center">
                            <p class="text-gray-300 mb-2">Estás a punto de eliminar a:</p>
                            <p class="text-white font-bold text-lg">${userName}</p>
                            ${userEmail ? `<p class="text-gray-400 text-sm">${userEmail}</p>` : ''}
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
            <h1 class="text-2xl md:text-3xl font-bold ">Administración de Usuarios</h1>
            <p class="text-sm text-gray-600 mt-1">Gestiona los usuarios del sistema</p>
        </div>

        <!-- Botón de acción -->
        <a href="{{ route('admin.create') }}"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Crear Nuevo Usuario
        </a>
    </div>

    <!-- Contenedor para la tabla DataTable -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <h2 class="text-lg font-semibold text-gray-800">Listado de Usuarios</h2>
                <span class="ml-2 px-2.5 py-0.5 bg-indigo-100 text-indigo-800 text-xs font-medium rounded-full">
                    Total: {{ count($usuarios) }}
                </span>
            </div>
        </div>

        <!-- DataTable con estilos Tailwind -->
        <div class="p-6" id="dataTable-container">
            <table id="example1" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nro</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Correo</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contraseña</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de Ingreso</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $contador = 0; ?>
                    @foreach($usuarios as $usuario)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <?php echo $contador = $contador + 1; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                    <span class="text-indigo-600 font-medium text-sm">
                                        {{ substr($usuario->name, 0, 2) }}
                                    </span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $usuario->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                {{ $usuario->email }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <span class="font-mono bg-gray-100 px-2 py-1 rounded text-xs">
                                {{ substr($usuario->password, 0, 15) }}...
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ $usuario->fecha_ingreso }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            @if($usuario->roles->isNotEmpty())
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
            {{ $usuario->hasRole('admin') ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $usuario->roles->first()->name)) }}
                            </span>
                            @else
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                Sin rol
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                            <div class="flex items-center justify-center space-x-3">
                                <a href="{{ route('admin.edit',$usuario->id) }}" class="inline-flex items-center p-3 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors duration-200" title="Editar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>

                                <form action="{{ url('admin/' . $usuario->id) }}" method="post" class="form-eliminar inline" data-user-name="{{ $usuario->name }}" data-user-email="{{ $usuario->email }}">
                                    @csrf
                                    {{ method_field('DELETE') }}
                                    <button type="submit" class="inline-flex items-center p-3 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors duration-200" title="Eliminar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    $("#example1").DataTable({
                        "responsive": true,
                        "lengthChange": true,
                        "autoWidth": false,
                        "dom": "<'mb-4'<'flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4'B><'mt-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4'f>>" +
                            "<'overflow-x-auto'tr>" +
                            "<'mt-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4'<'text-sm text-gray-700'i><'pagination'p>>",

                        "language": {
                            "responsive": true,
                            "emptyTable": "No hay información disponible",
                            "info": "Mostrando _START_ a _END_ de _TOTAL_ USUARIOS",
                            "infoEmpty": "Mostrando 0 a 0 de 0 Usuarios",
                            "infoFiltered": "(filtrado de _MAX_ registros Usuarios)",
                            "lengthMenu": "Mostrar _MENU_ Usuarios",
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
                            // Estilizar el input de búsqueda
                            $('.dataTables_filter input').addClass('px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500');
                            $('.dataTables_filter label').addClass('text-sm text-gray-700');

                            // Estilizar el select de longitud
                            $('.dataTables_length select').addClass('px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 mx-2');
                            $('.dataTables_length label').addClass('text-sm text-gray-700');

                            // Estilizar la paginación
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

<!-- Estilos adicionales para mejorar la apariencia -->
<style>
    /* Ajustes para DataTables con Tailwind */
    .dataTables_wrapper {
        width: 100%;
    }

    .dataTables_filter {
        margin-bottom: 1rem;
    }

    .dataTables_length {
        margin-bottom: 1rem;
    }

    /* Estilos para los botones de paginación */
    .paginate_button {
        cursor: pointer;
    }

    .paginate_button.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Estilos para los botones de exportación */
    .dt-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    /* Hover effects */
    tr:hover td {
        background-color: rgba(243, 244, 246, 0.5);
    }

    /* Responsive adjustments */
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