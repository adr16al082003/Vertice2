@extends('layouts.generador')

@section('content')
<div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">

        {{-- ══════════ BARRA DE ACCIONES ══════════ --}}
        <div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <a href="{{ route('cv.index') }}"
               class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-900 font-medium transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Volver a la lista
            </a>

            <button type="button" onclick="window.print()"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg shadow-sm transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Imprimir / Guardar PDF
            </button>
        </div>

        {{-- ══════════ TARJETA PRINCIPAL ══════════ --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- ── HEADER CON FOTO ── --}}
            <div class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-900 px-6 sm:px-10 py-10 text-white">
                <div class="flex flex-col sm:flex-row items-center sm:items-end gap-6">

                   {{-- Foto / Avatar --}}
<div class="flex-shrink-0">
    @if($curriculum->foto)
        <img src="{{ asset('storage/' . $curriculum->foto) }}"
             alt="{{ $curriculum->nombre_completo }}"
             class="w-28 h-28 rounded-2xl object-cover ring-4 ring-white/20 shadow-2xl">
    @else
        <div class="w-28 h-28 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-bold text-4xl ring-4 ring-white/20 shadow-2xl">
            {{ strtoupper(substr($curriculum->nombre_completo ?? 'N', 0, 1)) }}
        </div>
    @endif
</div>

                    {{-- Nombre + datos rápidos --}}
                    <div class="flex-1 text-center sm:text-left min-w-0">
                        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight break-words">
                            {{ $curriculum->nombre_completo ?? 'Sin nombre' }}
                        </h1>
                        @if($curriculum->perfil_profesional)
                            <p class="text-emerald-100/90 text-sm mt-2 max-w-xl line-clamp-2">
                                {{ Str::limit($curriculum->perfil_profesional, 140) }}
                            </p>
                        @endif

                        {{-- Chips de contacto rápido --}}
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mt-4">
                            @if($curriculum->edad)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-xs font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    {{ $curriculum->edad }} años
                                </span>
                            @endif
                            @if($curriculum->ubicacion)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-xs font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $curriculum->ubicacion }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── CONTACTO ── --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-px bg-slate-200 border-b border-slate-200">
                @if($curriculum->telefono)
                    <div class="bg-white px-6 py-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Teléfono</p>
                            <p class="text-sm font-semibold text-slate-900 tabular-nums truncate">{{ $curriculum->telefono }}</p>
                        </div>
                    </div>
                @endif
                @if($curriculum->correo)
                    <div class="bg-white px-6 py-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Correo</p>
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $curriculum->correo }}</p>
                        </div>
                    </div>
                @endif
                @if($curriculum->cedula)
                    <div class="bg-white px-6 py-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Cédula</p>
                            <p class="text-sm font-semibold text-slate-900 tabular-nums truncate">{{ $curriculum->cedula }}</p>
                        </div>
                    </div>
                @endif
                @if($curriculum->redes)
                    <div class="bg-white px-6 py-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Redes</p>
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $curriculum->redes }}</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- ── CONTENIDO ── --}}
            <div class="p-6 sm:p-10 space-y-10">

                {{-- Perfil Profesional --}}
                @if($curriculum->perfil_profesional)
                <section>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-1 h-5 rounded-full bg-emerald-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Perfil Profesional</h2>
                    </div>
                    <p class="text-slate-600 leading-relaxed whitespace-pre-line break-words">{{ $curriculum->perfil_profesional }}</p>
                </section>
                @endif

                {{-- Experiencia Laboral --}}
                @if(!empty($curriculum->experiencia_laboral))
                <section>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-emerald-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Experiencia Laboral</h2>
                    </div>
                    <div class="space-y-4">
                        @foreach($curriculum->experiencia_laboral as $exp)
                            @if(is_array($exp))
                                <div class="relative pl-6 border-l-2 border-slate-200">
                                    <div class="absolute -left-[7px] top-1.5 w-3 h-3 rounded-full bg-emerald-500 ring-4 ring-white"></div>
                                    <div class="bg-slate-50 rounded-xl p-4">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-1">
                                            <h3 class="text-sm font-bold text-slate-900">{{ $exp['cargo'] ?? $exp['puesto'] ?? 'Cargo' }}</h3>
                                            @if(!empty($exp['periodo']))
                                                <span class="text-xs font-medium text-slate-500 tabular-nums">{{ $exp['periodo'] }}</span>
                                            @endif
                                        </div>
                                        @if(!empty($exp['empresa']))
                                            <p class="text-xs font-semibold text-emerald-600 mb-2">{{ $exp['empresa'] }}</p>
                                        @endif
                                        @if(!empty($exp['descripcion']))
                                            <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $exp['descripcion'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="relative pl-6 border-l-2 border-slate-200">
                                    <div class="absolute -left-[7px] top-1.5 w-3 h-3 rounded-full bg-emerald-500 ring-4 ring-white"></div>
                                    <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $exp }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- Educación (CORREGIDO: título, instituto, año, estado) --}}
                @if(!empty($curriculum->educacion))
                <section>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-emerald-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Educación</h2>
                    </div>
                    <div class="space-y-4">
                        @foreach($curriculum->educacion as $edu)
                            @if(is_array($edu))
                                <div class="relative pl-6 border-l-2 border-slate-200">
                                    <div class="absolute -left-[7px] top-1.5 w-3 h-3 rounded-full bg-emerald-500 ring-4 ring-white"></div>
                                    <div class="bg-slate-50 rounded-xl p-4">
                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-1">
                                            <div class="min-w-0">
                                                <h3 class="text-sm font-bold text-slate-900 break-words">
                                                    {{ $edu['titulo'] ?? 'Título' }}
                                                </h3>
                                                @if(!empty($edu['instituto']))
                                                    <p class="text-xs font-semibold text-emerald-600 mt-0.5">
                                                        {{ $edu['instituto'] }}
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-2 flex-shrink-0">
                                                @if(!empty($edu['anio']))
                                                    <span class="text-xs font-medium text-slate-500 tabular-nums">{{ $edu['anio'] }}</span>
                                                @endif
                                                @if(!empty($edu['estado']))
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wide rounded-md border border-emerald-100">
                                                        {{ $edu['estado'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="relative pl-6 border-l-2 border-slate-200">
                                    <div class="absolute -left-[7px] top-1.5 w-3 h-3 rounded-full bg-emerald-500 ring-4 ring-white"></div>
                                    <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $edu }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- Cursos --}}
                @if(!empty($curriculum->cursos))
                <section>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-emerald-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Cursos y Certificaciones</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($curriculum->cursos as $curso)
                            @if(is_array($curso))
                                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                                    <h3 class="text-sm font-bold text-slate-900">{{ $curso['nombre'] ?? $curso['titulo'] ?? 'Curso' }}</h3>
                                    @if(!empty($curso['institucion']) || !empty($curso['instituto']))
                                        <p class="text-xs font-semibold text-emerald-600 mt-1">{{ $curso['institucion'] ?? $curso['instituto'] }}</p>
                                    @endif
                                    @if(!empty($curso['anio']) || !empty($curso['periodo']))
                                        <p class="text-xs text-slate-500 mt-1 tabular-nums">{{ $curso['anio'] ?? $curso['periodo'] }}</p>
                                    @endif
                                </div>
                            @else
                                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                                    <p class="text-sm text-slate-700 leading-relaxed">{{ $curso }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- Habilidades --}}
                @if(!empty($curriculum->habilidades))
                <section>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-emerald-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Habilidades</h2>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($curriculum->habilidades as $habilidad)
                            @php
                                $texto = is_array($habilidad) ? ($habilidad['nombre'] ?? json_encode($habilidad)) : $habilidad;
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-lg border border-emerald-100">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $texto }}
                            </span>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- Si no hay nada más que mostrar --}}
                @if(
                    !$curriculum->perfil_profesional &&
                    empty($curriculum->experiencia_laboral) &&
                    empty($curriculum->educacion) &&
                    empty($curriculum->cursos) &&
                    empty($curriculum->habilidades)
                )
                    <div class="text-center py-8">
                        <p class="text-sm text-slate-400 italic">Este currículum aún no tiene contenido detallado.</p>
                    </div>
                @endif

            </div>
        </div>

        {{-- Footer sutil --}}
        <p class="mt-10 text-center text-xs text-slate-400">
            Generador de Proyectos · Currículum generado
        </p>
    </div>
</div>
@endsection