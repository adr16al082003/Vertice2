{{-- resources/views/registrosInj/success.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Exitoso - INJ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1e40af 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .success-icon {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.3);
        }
        .border-gradient {
            border-image: linear-gradient(135deg, #3b82f6, #8b5cf6) 1;
        }
    </style>
</head>
<body class="hero-gradient min-h-screen flex items-center justify-center p-4">
    <div class="container mx-auto px-4">
        <!-- Tarjeta Principal -->
        <div class="max-w-2xl mx-auto glass-card rounded-2xl shadow-2xl p-8 hover-lift relative overflow-hidden">
            <!-- Línea decorativa superior -->
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 via-purple-500 to-blue-500"></div>

            <!-- Logo y Header -->
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Instituto Nacional de la Juventud</h2>
                        <p class="text-xs text-gray-500">Gerencia de Proyectos INJ</p>
                    </div>
                </div>
                <div class="bg-blue-50 px-4 py-2 rounded-lg border border-blue-100">
                    <span class="text-xs font-semibold text-blue-600">#{{ $registro->id ?? 'N/A' }}</span>
                </div>
            </div>

            <!-- Icono de Éxito -->
            <div class="text-center mb-6">
                <div class="inline-block p-4 bg-green-50 rounded-full success-icon">
                    <svg class="w-24 h-24 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Título -->
            <h1 class="text-4xl font-bold text-center mb-2 gradient-text">
                ¡Registro Exitoso!
            </h1>
            <p class="text-center text-gray-600 mb-8">
                Su proyecto ha sido registrado correctamente en el sistema
            </p>

            <!-- Detalles del Registro -->
            @isset($registro)
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6 mb-8 border border-blue-100">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 sm:col-span-1">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nombre del Proyecto</label>
                        <p class="text-gray-800 font-medium mt-1">{{ $registro->nombre }}</p>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Tipo de Proyecto</label>
                        <p class="text-gray-800 font-medium mt-1">{{ $registro->tipo }}</p>
                    </div>
                    <div class="col-span-2">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado del Registro</label>
                        <div class="mt-1 flex items-center space-x-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <span class="w-2 h-2 bg-yellow-400 rounded-full mr-2 animate-pulse"></span>
                                {{ ucfirst($registro->estatus ?? 'pendiente') }}
                            </span>
                            <span class="text-xs text-gray-500">• En revisión</span>
                        </div>
                    </div>
                </div>
            </div>
            @endisset

            <!-- Mensaje de Seguimiento -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-8 rounded-r-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-700 font-medium">Próximos pasos</p>
                        <p class="text-sm text-blue-600 mt-1">
                            Su proyecto será evaluado por el equipo de la Gerencia de Proyectos INJ. 
                            Recibirá una notificación cuando su registro sea procesado.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('registrosInj.index') }}"
                    class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Nuevo Registro
                </a>
                
            </div>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <p class="text-xs text-gray-500">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Datos protegidos • INJ 2026
                </p>
                <div class="flex items-center justify-center space-x-4 mt-2">
                    <span class="text-xs text-gray-400">Sistema de Gestión de Proyectos v2.0</span>
                    <span class="w-px h-4 bg-gray-300"></span>
                    <span class="text-xs text-gray-400">Gerencia de Proyectos</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>