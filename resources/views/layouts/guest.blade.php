<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('img/ministerio.jpeg') }}">
    <title>Inj - Gerencia de Proyectos</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-950 overflow-x-hidden">

<div class="min-h-screen flex flex-col lg:flex-row w-full">

    <!-- ==================== HERO / LADO IZQUIERDO ==================== -->
    <div class="relative lg:w-1/2 w-full min-w-0 min-h-[50vh] lg:min-h-screen overflow-hidden flex items-center justify-center">

        <!-- Imagen de fondo con overlay -->
        <div class="absolute inset-0">
            <img alt="Hero background"
                 class="w-full h-full object-cover scale-105">
            <!-- Overlay gradiente -->
            <div class="absolute inset-0 bg-gradient-to-br from-slate-950/95 via-slate-900/85 to-blue-950/90"></div>
            <!-- Patrón decorativo -->
            <div class="absolute inset-0 opacity-[0.07]"
                 style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 32px 32px;"></div>
        </div>

        <!-- Blobs decorativos animados -->
        <div class="absolute -top-24 -left-24 w-72 sm:w-96 h-72 sm:h-96 bg-blue-500/30 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-24 -right-24 w-72 sm:w-96 h-72 sm:h-96 bg-emerald-500/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>

        <!-- Contenido del hero -->
        <div class="relative z-10 px-6 sm:px-10 lg:px-14 py-10 sm:py-12 max-w-2xl w-full text-center lg:text-left">

            <!-- Logos -->
            <div class="flex items-center justify-center lg:justify-start gap-3 sm:gap-4 mb-6 sm:mb-8 flex-wrap">
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-2.5 sm:p-3 shadow-2xl shadow-blue-500/20 ring-1 ring-white/20 hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset('img/logov2.jpg') }}" alt="Logo principal" class="h-12 sm:h-14 w-auto object-contain">
                </div>
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-2.5 sm:p-3 shadow-2xl shadow-blue-500/20 ring-1 ring-white/20 hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset('img/inj.jpg') }}" alt="Logo secundario" class="h-12 sm:h-14 w-auto object-contain rounded-lg">
                </div>
            </div>

            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-400/30 backdrop-blur-sm mb-5 sm:mb-6">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="text-xs font-semibold text-blue-200 tracking-wide uppercase">Sistema Activo</span>
            </div>

            <!-- Título -->
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-4 tracking-tight">
                Mapa
                <span class="bg-gradient-to-r from-blue-400 via-cyan-400 to-emerald-400 bg-clip-text text-transparent">
                    Productivo
                </span>
            </h1>

            <!-- Subtítulo -->
            <p class="text-slate-300 text-sm sm:text-base lg:text-lg leading-relaxed mb-6 max-w-xl mx-auto lg:mx-0">
                Gerencia de Investigación, Evaluación y Control de Proyectos —
                <span class="text-white font-semibold">Vértice 2</span>
            </p>

            <!-- Línea decorativa -->
            <div class="hidden lg:block w-24 h-1 bg-gradient-to-r from-blue-500 to-emerald-400 rounded-full mb-8"></div>

            <!-- Features mini -->
            <div class="hidden lg:grid grid-cols-1 gap-3 max-w-md">
                <div class="flex items-center gap-3 text-slate-300">
                    <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-blue-500/20 border border-blue-400/30 flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <span class="text-sm">Caracterización Emprendedora de la Juventud</span>
                </div>
                <div class="flex items-center gap-3 text-slate-300">
                    <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <span class="text-sm">Gestión ágil de proyectos</span>
                </div>
                <div class="flex items-center gap-3 text-slate-300">
                    <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-cyan-500/20 border border-cyan-400/30 flex items-center justify-center">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <span class="text-sm">Reportes en tiempo real</span>
                </div>
            </div>
        </div>

        <!-- Wave decorativa inferior (solo desktop) -->
        <div class="hidden lg:block absolute bottom-0 right-0 w-24 xl:w-32 h-full pointer-events-none">
            <svg class="h-full w-full" preserveAspectRatio="none" viewBox="0 0 100 800" fill="none">
                <path d="M0,0 C60,200 40,400 80,600 C100,700 60,750 0,800 L0,800 L0,0 Z"
                      fill="rgb(2 6 23)" fill-opacity="0.4"/>
            </svg>
        </div>
    </div>

    <!-- ==================== FORMULARIO / LADO DERECHO ==================== -->
    <div class="relative lg:w-1/2 w-full min-w-0 flex items-center justify-center px-5 sm:px-8 lg:px-12 py-12 bg-slate-950">

        <!-- Fondo sutil -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 right-0 w-72 h-72 bg-blue-600/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-emerald-600/10 rounded-full blur-3xl"></div>
        </div>

        <div class="relative w-full max-w-md">

            <!-- Card del formulario -->
            <div class="bg-slate-900/60 backdrop-blur-xl rounded-3xl shadow-2xl shadow-black/50 border border-slate-800/80 p-7 sm:p-10">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <div class="mt-6 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} Mapa Productivo. Todos los derechos reservados.
            </div>
        </div>

        <!-- Tooltips agrupados — ABAJO IZQUIERDA -->
        <div class="absolute bottom-6 left-6 lg:bottom-8 lg:left-8 z-20 flex items-center gap-3">

            <!-- Tooltip de ayuda (contraseña) -->
            <div class="tooltip-container">
                <span class="tooltip-icon">?</span>
                <span class="tooltip-text">
                    ¿Olvidaste tu contraseña?<br>
                    Comunícate al <span class="phone-number">04242281116</span><br>
                    por llamada o whatsapp
                </span>
            </div>

            
        </div>
    </div>

</div>

<style>
    /* Tooltip styles */
    .tooltip-container {
        position: relative;
        display: inline-flex;
    }
    .tooltip-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(59, 130, 246, 0.15);
        border: 1px solid rgba(59, 130, 246, 0.4);
        color: #60a5fa;
        font-weight: 700;
        font-size: 14px;
        cursor: help;
        transition: all 0.2s ease;
        backdrop-filter: blur(8px);
    }
    .tooltip-icon:hover {
        background: rgba(59, 130, 246, 0.3);
        transform: scale(1.1);
    }
    .tooltip-icon-user {
        color: #34d399;
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.4);
    }
    .tooltip-icon-user:hover {
        background: rgba(16, 185, 129, 0.3);
    }

    /* Tooltip base — abre hacia ARRIBA y DERECHA */
    .tooltip-text {
        visibility: hidden;
        opacity: 0;
        width: 240px;
        background: rgba(15, 23, 42, 0.98);
        color: #e2e8f0;
        text-align: left;
        border-radius: 12px;
        padding: 12px 14px;
        position: absolute;
        z-index: 50;
        bottom: 44px;
        left: 100%;
        margin-left: 10px;
        font-size: 12px;
        line-height: 1.5;
        border: 1px solid rgba(59, 130, 246, 0.3);
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.6);
        transition: opacity 0.25s ease, transform 0.25s ease;
        transform: translateX(-10px);
    }

    /* Tooltip de créditos — solo cambia el color */
    .tooltip-text-credits {
        border-color: rgba(16, 185, 129, 0.35);
    }

    .tooltip-container:hover .tooltip-text {
        visibility: visible;
        opacity: 1;
        transform: translateX(0);
    }

    .phone-number {
        color: #34d399;
        font-weight: 700;
    }

    /* Fade-in animation */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .min-h-screen > div > .relative {
        animation: fadeInUp 0.6s ease-out;
    }

    /* Evitar cualquier scroll lateral residual */
    html, body {
        overflow-x: hidden;
        max-width: 100%;
    }
</style>
</body>
</html>