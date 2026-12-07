@extends('layouts.generador')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">

        {{-- Barra de acciones: Volver + Imprimir --}}
        <div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            {{-- Botón Regresar --}}
            <a href="{{ route('documentos.index') }}"
                class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver a la lista
            </a>

            {{-- Botón de Imprimir / Exportar a PDF --}}
            <button type="button" onclick="window.print()"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/30 transition-all duration-200 hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Imprimir / Guardar PDF
            </button>
        </div>

        {{-- Tarjeta del Proyecto --}}
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/60 overflow-hidden">

            {{-- Header con gradiente --}}
            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-6 sm:px-8 py-8 text-white">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-2xl font-bold flex-shrink-0">
                        {{ strtoupper(substr($proyecto->autor_equipo ?? 'N', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-2xl sm:text-3xl font-bold break-words">{{ $proyecto->titulo_proyecto ?? 'Sin título' }}</h1>
                        <p class="text-indigo-100 mt-1 break-words">{{ $proyecto->autor_equipo ?? 'Sin autor' }}</p>
                    </div>
                </div>
            </div>

            {{-- Contenido --}}
            <div class="p-6 sm:p-8 space-y-6">

                {{-- Info general --}}
                @if($proyecto->institucion || $proyecto->fecha_presentacion)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @if($proyecto->institucion)
                    <div class="p-4 bg-slate-50 rounded-xl">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Institución</p>
                        <p class="text-slate-800 font-medium mt-1">{{ $proyecto->institucion }}</p>
                    </div>
                    @endif
                    @if($proyecto->fecha_presentacion)
                    <div class="p-4 bg-slate-50 rounded-xl">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Fecha de presentación</p>
                        <p class="text-slate-800 font-medium mt-1">{{ $proyecto->fecha_presentacion->format('d/m/Y') }}</p>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Secciones --}}
                @php
                $secciones = [
                    'resumen_ejecutivo' => 'Resumen Ejecutivo',
                    'problema' => 'Problema',
                    'justificacion' => 'Justificación',
                    'objetivo_general' => 'Objetivo General',
                    'objetivos_especificos' => 'Objetivos Específicos',
                    'analisis_demanda_oferta' => 'Análisis de Demanda y Oferta',
                    'propuesta_valor' => 'Propuesta de Valor',
                    'estrategia_comercializacion' => 'Estrategia de Comercialización',
                    'localizacion_tamano' => 'Localización y Tamaño',
                    'proceso_productivo' => 'Proceso Productivo',
                    'requerimientos_operativos' => 'Requerimientos Operativos',
                    'estructura_administrativa' => 'Estructura Administrativa',
                    'marco_legal' => 'Marco Legal',
                    'inversion_inicial' => 'Inversión Inicial',
                    'costos_operacion' => 'Costos de Operación',
                    'proyeccion_ingresos' => 'Proyección de Ingresos',
                    'evaluacion_financiera' => 'Evaluación Financiera',
                    'conclusiones_recomendaciones' => 'Conclusiones y Recomendaciones',
                ];
                @endphp

                @foreach($secciones as $campo => $titulo)
                    @if(!empty($proyecto->$campo))
                    <div class="border-t border-slate-100 pt-6">
                        <h2 class="text-lg font-bold text-slate-800 mb-3">{{ $titulo }}</h2>
                        <p class="text-slate-600 leading-relaxed whitespace-pre-line break-words">{{ $proyecto->$campo }}</p>
                    </div>
                    @endif
                @endforeach

            </div>
        </div>
    </div>
</div>
@endsection
