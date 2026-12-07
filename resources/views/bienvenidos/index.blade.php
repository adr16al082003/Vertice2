<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="{{ asset('img/ministerio.jpeg') }}">
    <title>Inj - Gerencia de Proyectos</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <style>
    * {
      font-family: 'Inter', sans-serif;
    }

    html, body {
      overflow-x: hidden;
    }

    /* ===== ANIMACIONES ===== */
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-15px) rotate(-0.5deg); }
    }

    @keyframes glow-pulse {
      0%, 100% { opacity: 0.6; transform: scale(1); }
      50% { opacity: 1; transform: scale(1.05); }
    }

    @keyframes slide-up {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slow-zoom {
      0% { transform: scale(1); }
      100% { transform: scale(1.15); }
    }

    @keyframes shimmer {
      0% { background-position: -1000px 0; }
      100% { background-position: 1000px 0; }
    }

    @keyframes pulse-ring {
      0% { transform: scale(0.8); opacity: 1; }
      100% { transform: scale(2.5); opacity: 0; }
    }

    @keyframes gradient-move {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }

    .animate-float { animation: float 6s ease-in-out infinite; }
    .animate-glow { animation: glow-pulse 4s ease-in-out infinite; }
    .animate-slow-zoom { animation: slow-zoom 20s ease-in-out infinite alternate; }
    .animate-pulse-ring { animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }

    .animate-slide-up { 
      opacity: 0;
      animation: slide-up 0.8s ease-out forwards;
    }
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
    .delay-300 { animation-delay: 0.3s; }
    .delay-400 { animation-delay: 0.4s; }
    .delay-500 { animation-delay: 0.5s; }
    .delay-600 { animation-delay: 0.6s; }

    /* ===== GLASSMORPHISM ===== */
    .glass {
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .glass-strong {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(24px);
      -webkit-backdrop-filter: blur(24px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* ===== GRADIENTE DE TEXTO ANIMADO ===== */
    .gradient-text {
      background: linear-gradient(90deg, #a3e635, #22c55e, #10b981, #a3e635);
      background-size: 300% 100%;
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      animation: gradient-move 6s ease infinite;
    }

    /* ===== BOTÓN SHIMMER ===== */
    .btn-shimmer {
      position: relative;
      overflow: hidden;
    }
    .btn-shimmer::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.7s ease;
    }
    .btn-shimmer:hover::before {
      left: 100%;
    }

    /* ===== NOISE OVERLAY ===== */
    .noise-overlay::after {
      content: '';
      position: absolute;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.4'/%3E%3C/svg%3E");
      opacity: 0.08;
      pointer-events: none;
      mix-blend-mode: overlay;
    }

    /* ===== SCROLLBAR ===== */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #1a0008; }
    ::-webkit-scrollbar-thumb { background: #e11d48; border-radius: 10px; }

    /* ===== ESTILOS PARA CONTADORES ===== */
.counter-card {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.counter-card:hover {
  transform: translateY(-4px);
}

.counter-number {
  font-variant-numeric: tabular-nums;
  letter-spacing: -0.02em;
  transition: all 0.3s ease;
}

.counter-number.animating {
  filter: blur(0.5px);
  opacity: 0.9;
}
  </style>
</head>

<body class="antialiased bg-black">
  {{-- 🔔 Alert de acceso denegado --}}
@if (session('error'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="relative mx-auto mb-6 max-w-4xl rounded-xl border-l-4 border-red-500 bg-white p-5 shadow-lg"
        role="alert"
    >
        <div class="flex items-start gap-4">

            {{-- Icono --}}
            <div class="flex-shrink-0">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-red-100 text-xl">
                    ⛔
                </span>
            </div>

            {{-- Contenido --}}
            <div class="flex-1">
                <h3 class="text-base font-bold text-red-700">
                    Acceso Denegado
                </h3>
                <p class="mt-1 text-sm text-gray-600">
                    {{ session('error') }}
                </p>
            </div>

            {{-- Botón cerrar --}}
            <button
                type="button"
                @click="show = false"
                class="text-gray-400 transition hover:text-gray-600"
                aria-label="Cerrar"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

        </div>
    </div>
@endif

  <section class="relative w-full min-h-screen overflow-hidden flex items-center justify-center noise-overlay">

    <!-- ===== CAPA 1: IMAGEN DE FONDO CON ZOOM LENTO ===== -->
    <div class="absolute inset-0 z-0">
      <img src="{{ asset('img/proyecto.jpg') }}" 
           alt="Fondo Mapa Productivo" 
           class="w-full h-full object-cover animate-slow-zoom">
    </div>

    <!-- ===== CAPA 2: OVERLAY DEGRADADO MULTICAPA ===== -->
    <div class="absolute inset-0 z-10 bg-gradient-to-br from-rose-950/90 via-rose-900/75 to-rose-800/85"></div>
    <div class="absolute inset-0 z-10 bg-gradient-to-t from-black/80 via-transparent to-black/40"></div>
    <div class="absolute inset-0 z-10" 
         style="background: radial-gradient(ellipse at center, transparent 0%, rgba(0,0,0,0.6) 100%);"></div>

    <!-- ===== CAPA 3: ORBES DECORATIVOS ===== -->
    <div class="absolute top-20 -left-20 w-96 h-96 bg-lime-500/20 rounded-full blur-3xl z-10 animate-glow"></div>
    <div class="absolute bottom-10 -right-20 w-[500px] h-[500px] bg-emerald-500/15 rounded-full blur-3xl z-10 animate-glow" style="animation-delay: 2s;"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-rose-500/10 rounded-full blur-3xl z-10"></div>

    <!-- ===== CAPA 4: GRID PATTERN ===== -->
    <div class="absolute inset-0 z-10 opacity-[0.07]" 
         style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 60px 60px;"></div>

    <!-- ===== CONTENIDO PRINCIPAL ===== -->
    <div class="relative z-20 max-w-7xl mx-auto px-6 md:px-12 py-20 flex flex-col lg:flex-row items-center justify-between gap-16 lg:gap-20 text-white">

      <!-- ===== COLUMNA IZQUIERDA: TEXTO ===== -->
      <div class="flex-1 text-left space-y-8 lg:pr-10">

        <!-- Badge -->
        <div class="animate-slide-up delay-100 inline-flex items-center gap-2 px-4 py-2 rounded-full glass-strong shadow-2xl">
          <span class="relative flex h-2 w-2">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-lime-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-lime-500"></span>
          </span>
          <span class="text-xs md:text-sm font-semibold tracking-wider uppercase text-lime-100">
            Gran Misión Venezuela Joven V2 · MinJuventud 
          </span>
        </div>

        <!-- Título principal -->
        <h1 class="animate-slide-up delay-200 text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-black leading-[1.05] tracking-tight">
          Caracterización del
          <span class="gradient-text block mt-2">mapa productivo</span>
          <span class="block mt-2 text-white/90">por estado</span>
        </h1>

        <!-- Línea decorativa -->
        <div class="animate-slide-up delay-300 flex items-center gap-3">
          <div class="h-1 w-16 bg-gradient-to-r from-lime-400 to-emerald-500 rounded-full"></div>
          <div class="h-1 w-8 bg-lime-400/40 rounded-full"></div>
          <div class="h-1 w-4 bg-lime-400/20 rounded-full"></div>
        </div>

        <!-- Descripción -->
        <p class="animate-slide-up delay-400 text-base md:text-lg lg:text-xl text-rose-50/85 max-w-2xl leading-relaxed">
          La caracterización del mapa productivo por estado no es solo un censo, sino una 
          <span class="text-lime-300 font-semibold">herramienta estratégica</span> para entender el motor económico 
          juvenil de cada región. Cada Responsable Estadal del Vértice 2 asume la tarea crítica de 
          identificar y sistematizar las diversas formas de actividades y proyectos económicos que 
          lidera la juventud.
        </p>

        <!-- Estadísticas rápidas -->
        <div class="animate-slide-up delay-500 grid grid-cols-3 gap-4 max-w-lg pt-2">
          <div class="glass rounded-xl px-4 py-3 text-center">
            <div class="text-2xl md:text-3xl font-bold text-lime-400">24</div>
            <div class="text-[10px] md:text-xs text-white/60 uppercase tracking-wider mt-1">Estados</div>
          </div>
          <div class="glass rounded-xl px-4 py-3 text-center">
            <div class="text-2xl md:text-3xl font-bold text-lime-400">100%</div>
            <div class="text-[10px] md:text-xs text-white/60 uppercase tracking-wider mt-1">Cobertura</div>
          </div>
          <div class="glass rounded-xl px-4 py-3 text-center">
            <div class="text-2xl md:text-3xl font-bold text-lime-400">GMVJ</div>
            <div class="text-[10px] md:text-xs text-white/60 uppercase tracking-wider mt-1">Vinculación</div>
          </div>
        </div>

        <!-- Botones -->
        <div class="animate-slide-up delay-600 flex flex-wrap items-center gap-4 pt-4">
          
          <!-- Botón principal -->
          <a href="{{ route('produccion.index') }}" 
             class="group relative btn-shimmer inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-lime-500 to-emerald-600 rounded-2xl font-bold text-base md:text-lg shadow-2xl shadow-lime-500/40 hover:shadow-lime-400/60 transition-all duration-300 hover:scale-[1.03] active:scale-100">
            <span class="relative z-10">Visualizar Mapa</span>
            <svg class="w-5 h-5 relative z-10 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
            </svg>
          </a>

          @can('ver admin')
          <!-- Botón secundario -->
          <a href="{{ route('admin.index') }}" 
             class="group inline-flex items-center gap-3 px-8 py-4 glass-strong rounded-2xl font-bold text-base md:text-lg hover:bg-white/15 transition-all duration-300 hover:scale-[1.03] active:scale-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span>Panel Admin</span>
          </a>
          @endcan

        </div>

      </div>

      <!-- ===== COLUMNA DERECHA: IMAGEN DESTACADA ===== -->
      <div class="flex-1 flex justify-center lg:justify-end items-center w-full max-w-md lg:max-w-lg">
        <div class="relative w-full animate-float">

          <!-- Anillo de pulso -->
          <div class="absolute inset-0 rounded-3xl border-2 border-lime-400/40 animate-pulse-ring"></div>

          <!-- Glow detrás -->
          <div class="absolute -inset-6 bg-gradient-to-tr from-lime-500/30 via-emerald-500/20 to-rose-500/30 rounded-[2rem] blur-3xl"></div>

          <!-- Card principal -->
          <div class="relative glass-strong rounded-3xl p-4 shadow-2xl">
            
            <!-- Barra superior estilo ventana -->
            <div class="flex items-center gap-2 mb-3 px-2">
              <div class="w-3 h-3 rounded-full bg-rose-500/80"></div>
              <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
              <div class="w-3 h-3 rounded-full bg-lime-500/80"></div>
            </div>

            <!-- Imagen -->
            <img src="{{ asset('img/proyecto.jpg') }}"
                 alt="Dashboard mapa productivo por estado - visualización ejecutiva"
                 class="w-full h-auto rounded-2xl shadow-2xl border border-white/10">

            <!-- Barra inferior -->
            <div class="flex items-center justify-between mt-3 px-2">
              <div class="flex items-center gap-2 text-[10px] text-white/50">
                
              </div>
              <span class="text-[10px] text-white/40 font-mono">V2 · 2026</span>
            </div>

          </div>

          <!-- Badge flotante -->
          <div class="absolute -bottom-5 -left-5 glass-strong py-2.5 px-4 rounded-2xl text-xs font-semibold shadow-2xl flex items-center gap-2 animate-float" style="animation-delay: 1s;">
            <span class="w-2 h-2 bg-lime-400 rounded-full animate-pulse"></span>
            <span>Conoce La Gerencia de Investigacion, Evaluación y Control de Proyectos</span>
          </div>

          

        </div>
      </div>

    </div>



    <!-- ===== VIGNETTE INFERIOR ===== -->
    <div class="absolute bottom-0 left-0 w-full h-40 bg-gradient-to-t from-black/60 to-transparent pointer-events-none z-10"></div>

  </section>

  <!-- ===== SECCIÓN DE CONTADORES ESTADÍSTICOS ===== -->
<section class="relative w-full py-20 overflow-hidden bg-gradient-to-b from-black via-rose-950/40 to-black">
  
  <!-- Orbes decorativos de fondo -->
  <div class="absolute top-0 left-1/4 w-96 h-96 bg-lime-500/10 rounded-full blur-3xl"></div>
  <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl"></div>
  <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-rose-500/5 rounded-full blur-3xl"></div>

  <!-- Grid pattern sutil -->
  <div class="absolute inset-0 opacity-[0.03]" 
       style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 40px 40px;"></div>

  <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12">

    <!-- Encabezado de sección -->
    <div class="text-center mb-16 space-y-4">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-strong shadow-2xl">
        <span class="relative flex h-2 w-2">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-lime-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2 w-2 bg-lime-500"></span>
        </span>
        <span class="text-xs md:text-sm font-semibold tracking-wider uppercase text-lime-100">
          Estadísticas en Tiempo Real
        </span>
      </div>
      
      <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-white leading-tight">
        Nuestro <span class="gradient-text">Impacto</span> en Números
      </h2>
      
      <p class="text-base md:text-lg text-rose-50/70 max-w-2xl mx-auto">
        Cada registro representa una oportunidad de crecimiento para la juventud venezolana
      </p>

      <div class="flex items-center justify-center gap-3 pt-2">
        <div class="h-1 w-16 bg-gradient-to-r from-lime-400 to-emerald-500 rounded-full"></div>
        <div class="h-1 w-8 bg-lime-400/40 rounded-full"></div>
        <div class="h-1 w-4 bg-lime-400/20 rounded-full"></div>
      </div>
    </div>

    <!-- CONTADOR PRINCIPAL - Total General -->
    <div class="mb-12">
      <div class="relative glass-strong rounded-3xl p-8 md:p-12 overflow-hidden group hover:scale-[1.01] transition-transform duration-500">
        
        <!-- Glow animado -->
        <div class="absolute -inset-1 bg-gradient-to-r from-lime-500/20 via-emerald-500/20 to-rose-500/20 rounded-3xl blur-2xl opacity-60 group-hover:opacity-100 transition-opacity duration-500"></div>
        
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-8">
          
          <!-- Texto -->
          <div class="text-center md:text-left flex-1">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-lime-500/20 border border-lime-400/30 mb-4">
              <svg class="w-4 h-4 text-lime-400" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
              <span class="text-xs font-bold uppercase tracking-wider text-lime-300">Total General</span>
            </div>
            
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-2">
              Registros Totales
            </h3>
            <p class="text-rose-50/70 text-sm md:text-base max-w-md">
              Suma de todos los registros de la Gran Misión Venezuela Joven "Vertice 2" y la Gerencia de Investigación, Evaluacion y control de proyectos "MinJuventud"
            </p>
          </div>

          <!-- Número animado -->
          <div class="flex-shrink-0 text-center">
            <div class="relative">
              <div class="absolute inset-0 bg-lime-400/30 blur-3xl rounded-full animate-pulse"></div>
              <div class="relative">
                <span class="counter-number text-6xl md:text-8xl lg:text-9xl font-black gradient-text leading-none block" 
                      data-target="{{ $totalGeneral }}">
                  0
                </span>
                <span class="block text-xs md:text-sm text-lime-300/70 uppercase tracking-widest mt-2 font-semibold">
                  Registros
                </span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- GRID DE CONTADORES - Programas GMVJ -->
    <div class="mb-8">
      <div class="flex items-center gap-3 mb-6">
        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-lime-500 to-emerald-600 shadow-lg shadow-lime-500/30">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
        </div>
        <div>
          <h3 class="text-xl md:text-2xl font-bold text-white">Gran Misión Venezuela Joven</h3>
          <p class="text-xs md:text-sm text-lime-300/70">Vértice 2 · "Vamos a trabajar"</p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Conuco Joven -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-lime-500/30 to-emerald-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-xl bg-lime-500/20 border border-lime-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-lime-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                </svg>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-lime-300/70 px-2 py-1 rounded-full bg-lime-500/10 border border-lime-400/20">
                Agrícola
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2" 
                 data-target="{{ $conucoJoven }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Manos Al Campo</h4>
            <p class="text-xs text-rose-50/50">Conuco Joven</p>
          </div>
        </div>

        <!-- Emprender Juntos -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-emerald-500/30 to-teal-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300/70 px-2 py-1 rounded-full bg-emerald-500/10 border border-emerald-400/20">
                Emprender
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2" 
                 data-target="{{ $emprenderJuntos }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Crear y Crecer</h4>
            <p class="text-xs text-rose-50/50">Emprender Juntos</p>
          </div>
        </div>

        <!-- Oficios Emergentes -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-cyan-500/30 to-blue-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-xl bg-cyan-500/20 border border-cyan-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-cyan-300/70 px-2 py-1 rounded-full bg-cyan-500/10 border border-cyan-400/20">
                Oficios
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2" 
                 data-target="{{ $oficiosEmergentes }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Ocupaciones Emergentes</h4>
            <p class="text-xs text-rose-50/50">Oficios</p>
          </div>
        </div>

        <!-- Mi Primera Chamba -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-rose-500/30 to-pink-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-xl bg-rose-500/20 border border-rose-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-rose-300/70 px-2 py-1 rounded-full bg-rose-500/10 border border-rose-400/20">
                Prácticas
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2" 
                 data-target="{{ $miPrimeraChamba }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Prácticas Profesionales</h4>
            <p class="text-xs text-rose-50/50">Mi Primera Chamba</p>
          </div>
        </div>

      </div>
    </div>

    <!-- GRID DE CONTADORES - Proyectos INJ -->
    <div class="mt-12">
      <div class="flex items-center gap-3 mb-6">
        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 shadow-lg shadow-blue-500/30">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
        </div>
        <div>
          <h3 class="text-xl md:text-2xl font-bold text-white">Instituto Nacional de la Juventud</h3>
          <p class="text-xs md:text-sm text-blue-300/70">Gerencia de Proyectos · INJ</p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Proyectos Agrícolas -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-green-500/30 to-lime-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-xl bg-green-500/20 border border-green-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-green-300/70 px-2 py-1 rounded-full bg-green-500/10 border border-green-400/20">
                Agrícola
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2" 
                 data-target="{{ $proyectosAgricola }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Proyectos Agrícolas</h4>
            <p class="text-xs text-rose-50/50">Tipo: Agricola</p>
          </div>
        </div>

        <!-- Proyectos Sociales -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-purple-500/30 to-violet-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-xl bg-purple-500/20 border border-purple-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-purple-300/70 px-2 py-1 rounded-full bg-purple-500/10 border border-purple-400/20">
                Social
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2" 
                 data-target="{{ $proyectosSocial }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Proyectos Sociales</h4>
            <p class="text-xs text-rose-50/50">Tipo: Social</p>
          </div>
        </div>

        <!-- Proyectos Tecnológicos -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-blue-500/30 to-cyan-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-blue-300/70 px-2 py-1 rounded-full bg-blue-500/10 border border-blue-400/20">
                Tech
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2" 
                 data-target="{{ $proyectosTecnologico }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Proyectos Tecnológicos</h4>
            <p class="text-xs text-rose-50/50">Tipo: Tecnológico</p>
          </div>
        </div>

        <!-- Proyectos Innovación -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-amber-500/30 to-orange-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 rounded-xl bg-amber-500/20 border border-amber-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-wider text-amber-300/70 px-2 py-1 rounded-full bg-amber-500/10 border border-amber-400/20">
                Innovación
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2" 
                 data-target="{{ $proyectosInnovacion }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Proyectos de Innovación</h4>
            <p class="text-xs text-rose-50/50">Tipo: Innovación</p>
          </div>
        </div>

      </div>
    </div>

    <!-- BARRA DE ESTADOS - Pendientes vs Aprobados -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-5">
      
      <!-- Total INJ -->
      <div class="glass-strong rounded-2xl p-6 flex items-center justify-between">
        <div>
          <p class="text-xs font-bold uppercase tracking-wider text-blue-300/70 mb-1">Total INJ</p>
          <div class="counter-number text-3xl md:text-4xl font-black text-white" 
               data-target="{{ $totalInj }}">
            0
          </div>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center">
          <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
        </div>
      </div>

      <!-- Pendientes -->
      <div class="glass-strong rounded-2xl p-6 flex items-center justify-between">
        <div>
          <p class="text-xs font-bold uppercase tracking-wider text-yellow-300/70 mb-1">Pendientes</p>
          <div class="counter-number text-3xl md:text-4xl font-black text-yellow-400" 
               data-target="{{ $pendientes }}">
            0
          </div>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-yellow-500/20 border border-yellow-400/30 flex items-center justify-center">
          <svg class="w-7 h-7 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
      </div>

      <!-- Aprobados -->
      <div class="glass-strong rounded-2xl p-6 flex items-center justify-between">
        <div>
          <p class="text-xs font-bold uppercase tracking-wider text-emerald-300/70 mb-1">Aprobados</p>
          <div class="counter-number text-3xl md:text-4xl font-black text-emerald-400" 
               data-target="{{ $aprobados }}">
            0
          </div>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center">
          <svg class="w-7 h-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
      </div>

    </div>

    <!-- ===== NUEVA SECCIÓN: HERRAMIENTAS DE GESTIÓN ===== -->
    
    <div class="mt-12">
      <div class="flex items-center gap-3 mb-6">
        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-fuchsia-500 to-purple-600 shadow-lg shadow-fuchsia-500/30">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
          </svg>
        </div>
        <div>
          <h3 class="text-xl md:text-2xl font-bold text-white">Herramientas de Gestión</h3>
          <p class="text-xs md:text-sm text-fuchsia-300/70">Documentos generados · Generador INJ · GMVJ-V2</p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

        <!-- Currículums -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-fuchsia-500/30 to-pink-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
              @can('ver cv')
            <a href="{{ route('cv.index') }}">
              <div class="w-12 h-12 rounded-xl bg-fuchsia-500/20 border border-fuchsia-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-fuchsia-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
              </div>
              </a>
              @endcan
              <span class="text-[10px] font-bold uppercase tracking-wider text-fuchsia-300/70 px-2 py-1 rounded-full bg-fuchsia-500/10 border border-fuchsia-400/20">
                CV
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2"
                 data-target="{{ $totalCurriculums }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Currículums Generados</h4>
            <p class="text-xs text-rose-50/50">Documentos PDF / HTML</p>
          </div>
        </div>

        <!-- Proyectos -->
        
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-indigo-500/30 to-blue-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
          <div class="flex items-center justify-between mb-4">
          @can('ver documentos')
            <a href="{{ route('documentos.index') }}">
              <div class="w-12 h-12 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
              </div>
              </a>
              @endcan
              <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-300/70 px-2 py-1 rounded-full bg-indigo-500/10 border border-indigo-400/20">
                Docs
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2"
                 data-target="{{ $totalProyectos }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Proyectos Documentados</h4>
            <p class="text-xs text-rose-50/50">Documentos de Proyectos</p>
          </div>
        </div>
        
        

        <!-- Estructuras de Costo -->
        <div class="counter-card group relative glass rounded-2xl p-6 overflow-hidden hover:scale-[1.03] transition-all duration-300">
          <div class="absolute -inset-0.5 bg-gradient-to-br from-teal-500/30 to-cyan-600/30 rounded-2xl blur opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="relative">
            <div class="flex items-center justify-between mb-4">
            @can('ver costos')
            <a href="{{ route('costos.index') }}">
              <div class="w-12 h-12 rounded-xl bg-teal-500/20 border border-teal-400/30 flex items-center justify-center">
                <svg class="w-6 h-6 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m-6 4h6m-6 4h4M5 5a2 2 0 012-2h10a2 2 0 012 2v16a2 2 0 01-2 2H7a2 2 0 01-2-2V5z"/>
                </svg>
              </div>
              </a>
              @endcan  
              <span class="text-[10px] font-bold uppercase tracking-wider text-teal-300/70 px-2 py-1 rounded-full bg-teal-500/10 border border-teal-400/20">
                Costos
              </span>
            </div>
            <div class="counter-number text-4xl md:text-5xl font-black text-white mb-2"
                 data-target="{{ $totalEstructurasCosto }}">
              0
            </div>
            <h4 class="text-sm font-bold text-white/90 mb-1">Estructuras de Costo</h4>
            <p class="text-xs text-rose-50/50">Planillas Generadas</p>
          </div>
        </div>

      </div>
    </div>
    

  </div>

  <!-- Vignette inferior -->
  <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black to-transparent pointer-events-none"></div>

</section>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Función para animar contadores
    function animateCounter(element) {
      const target = parseInt(element.getAttribute('data-target')) || 0;
      const duration = 2000; // 2 segundos
      const start = 0;
      const startTime = performance.now();
      
      // Formatear número con separador de miles
      const formatNumber = (num) => {
        return num.toLocaleString('es-VE');
      };
      
      function updateCounter(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Easing function (ease-out cubic)
        const easeOut = 1 - Math.pow(1 - progress, 3);
        const current = Math.floor(start + (target - start) * easeOut);
        
        element.textContent = formatNumber(current);
        
        if (progress < 1) {
          requestAnimationFrame(updateCounter);
        } else {
          element.textContent = formatNumber(target);
        }
      }
      
      requestAnimationFrame(updateCounter);
    }
    
    // Observer para iniciar animación cuando sea visible
    const counters = document.querySelectorAll('.counter-number');
    
    const observerOptions = {
      threshold: 0.3,
      rootMargin: '0px 0px -100px 0px'
    };
    
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          counterObserver.unobserve(entry.target);
        }
      });
    }, observerOptions);
    
    counters.forEach(counter => {
      counterObserver.observe(counter);
    });
  });
</script>

</body>

</html>