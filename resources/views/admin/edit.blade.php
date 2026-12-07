@extends('layouts.primero')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <div class="container mx-auto px-4 py-8 lg:py-12">
        <!-- Mensajes Flash -->
        @if(session('mensaje'))
        <div class="mb-6 max-w-4xl mx-auto">
            <div class="bg-green-50 border-l-4 border-green-500 rounded-r-xl p-4 shadow-lg">
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <p class="ml-3 text-sm font-medium text-green-800">{{ session('mensaje') }}</p>
                </div>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 max-w-4xl mx-auto">
            <div class="bg-red-50 border-l-4 border-red-500 rounded-r-xl p-4 shadow-lg">
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <p class="ml-3 text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Header con estadísticas -->
        <div class="mb-8 lg:mb-12">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                        Editar Usuario
                    </h1>
                    <p class="text-gray-600 mt-2 text-lg">Modifica los datos del usuario en el sistema</p>
                </div>

                <!-- Badge de estado del usuario -->
                <div class="mt-4 md:mt-0">
                    <span class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-700 rounded-xl text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        ID: {{ $usuario->id ?? 'Nuevo' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Grid principal: Formulario + Info -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Columna del formulario (ocupa 2 columnas) -->
            <div class="lg:col-span-2">
                <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-xl border border-white/20 p-6 lg:p-8">
                    <form action="{{ route('admin.update', $usuario->id) }}" method="POST" id="editUserForm">
                        @csrf
                        @method('PUT')

                        <!-- Barra de progreso visual -->
                        <div class="mb-8">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-700">Editando perfil</span>
                                <span class="text-sm font-medium text-blue-600">ID: {{ $usuario->id }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full w-2/3"></div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <!-- Nombre con icono -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2" for="name">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400 group-focus-within:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        Nombre completo
                                    </span>
                                </label>
                                <input
                                    type="text"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all group-hover:border-gray-300 @error('name') border-red-500 @enderror"
                                    id="name"
                                    name="name"
                                    placeholder="Ej: Juan Carlos Pérez González"
                                    value="{{ old('name', $usuario->name) }}"
                                    required>
                                @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email con icono -->
                            <div class="group">
                                <label class="block text-sm font-semibold text-gray-700 mb-2" for="email">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400 group-focus-within:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                        Correo electrónico
                                    </span>
                                </label>
                                <input
                                    type="email"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all group-hover:border-gray-300 @error('email') border-red-500 @enderror"
                                    id="email"
                                    name="email"
                                    placeholder="ejemplo@empresa.com"
                                    value="{{ old('email', $usuario->email) }}"
                                    required>
                                @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Grid para contraseñas (opcional en edición) -->
                            <div class="relative">
                                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                    <div class="w-full border-t border-gray-200"></div>
                                </div>
                                <div class="relative flex justify-center">
                                    <span class="px-3 bg-white text-sm font-medium text-gray-500">Cambiar contraseña (opcional)</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <!-- Contraseña -->
                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2" for="password">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400 group-focus-within:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                            </svg>
                                            Nueva contraseña
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="password"
                                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all group-hover:border-gray-300 pr-10 @error('password') border-red-500 @enderror"
                                            id="password"
                                            name="password"
                                            placeholder="Nueva contraseña (dejar vacío para no cambiar)">
                                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                            <svg class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Confirmar contraseña -->
                                <div class="group">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2" for="password_confirmation">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400 group-focus-within:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                            </svg>
                                            Confirmar contraseña
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="password"
                                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all group-hover:border-gray-300 pr-10 @error('password_confirmation') border-red-500 @enderror"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            placeholder="Confirmar nueva contraseña">
                                        <button type="button" id="toggleConfirmPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                            <svg class="h-5 w-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password_confirmation')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Selector de rol -->
                            <div class="group mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2" for="rol">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Rol
                                    </span>
                                </label>
                                <select name="rol" id="rol"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all @error('rol') border-red-500 @enderror">
                                    <option value="">Seleccione un rol</option>
                                    @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ (old('rol', $rolUsuario) == $role->name) ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('rol')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Botones de acción mejorados -->
                        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-100">
                            <button
                                type="submit"
                                id="submitButton"
                                class="flex-1 px-6 py-3.5 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all duration-200 transform hover:scale-[1.02] focus:ring-4 focus:ring-blue-300 flex items-center justify-center gap-2 shadow-lg shadow-blue-500/25 disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                <span id="buttonText">Actualizar usuario</span>
                            </button>

                            <a
                                href="{{ route('admin.index') }}"
                                class="px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Columna de información - Mantiene exactamente el mismo estilo -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-3xl shadow-xl p-6 lg:p-8 text-white sticky top-8">
                    <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Información del usuario
                    </h3>

                    <div class="space-y-6">
                        <!-- Avatar del usuario -->
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                            <h4 class="font-semibold mb-3 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Perfil actual
                            </h4>
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-2xl">
                                    {{ strtoupper(substr($usuario->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-lg">{{ $usuario->name }}</p>
                                    <p class="text-sm text-blue-200">{{ $usuario->email }}</p>
                                    <p class="text-xs text-blue-300 mt-1">Miembro desde {{ $usuario->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tips de seguridad -->
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                            <h4 class="font-semibold mb-3 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                Al editar usuario
                            </h4>
                            <ul class="text-sm space-y-2 text-blue-100">
                                <li class="flex items-center gap-2">
                                    <span class="w-1 h-1 bg-blue-200 rounded-full"></span>
                                    Verifica que sea el usuario que quieras actualizar
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1 h-1 bg-blue-200 rounded-full"></span>
                                    Si no deseas cambiar la contraseña, déjala en blanco
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1 h-1 bg-blue-200 rounded-full"></span>
                                    Los cambios son inmediatos
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1 h-1 bg-blue-200 rounded-full"></span>
                                    El usuario mantendrá su contraseña actual si no la modificas
                                </li>
                            </ul>
                        </div>

                        <!-- Info adicional -->
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                            <h4 class="font-semibold mb-3 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Fechas importantes
                            </h4>
                            <div class="text-sm space-y-2">
                                <p class="flex justify-between">
                                    <span class="text-blue-200">Creado:</span>
                                    <span>{{ $usuario->created_at->format('d/m/Y H:i') }}</span>
                                </p>
                                <p class="flex justify-between">
                                    <span class="text-blue-200">Última actualización:</span>
                                    <span>{{ $usuario->updated_at->format('d/m/Y H:i') }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mensajes de error mejorados -->
        @if ($errors->any())
        <div class="mt-8 max-w-4xl mx-auto">
            <div class="bg-red-50 border-l-4 border-red-500 rounded-r-xl p-4 shadow-lg">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Por favor corrige los siguientes errores:</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
// Prevenir envíos múltiples
document.getElementById('editUserForm')?.addEventListener('submit', function(e) {
    const button = document.getElementById('submitButton');
    const buttonText = document.getElementById('buttonText');
    
    if (button.disabled) {
        e.preventDefault();
        return;
    }
    
    button.disabled = true;
    buttonText.innerHTML = `
        <svg class="animate-spin h-5 w-5 mr-2 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Actualizando usuario...
    `;
});

// Toggle password visibility
document.getElementById('togglePassword')?.addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
});

document.getElementById('toggleConfirmPassword')?.addEventListener('click', function() {
    const passwordInput = document.getElementById('password_confirmation');
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
});
</script>

<style>
@keyframes spin {
    to { transform: rotate(360deg); }
}
.animate-spin {
    animation: spin 1s linear infinite;
}
</style>
@endsection