@extends('layouts.generador')

@section('content')
<div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">

        {{-- ══════════ BARRA DE ACCIONES ══════════ --}}
        <div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <a href="{{ route('costos.index') }}"
               class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-900 font-medium transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Volver a la lista
            </a>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                @if($costo->planilla_path)
                    <a href="{{ $costo->url_planilla }}" target="_blank"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg border border-slate-200 hover:border-slate-300 transition-all duration-200 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Planilla
                    </a>
                @endif
                <button type="button" onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg shadow-sm transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Imprimir / Guardar PDF
                </button>
            </div>
        </div>

        {{-- ══════════ TARJETA PRINCIPAL ══════════ --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- ── HEADER ── --}}
            <div class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-amber-900 px-6 sm:px-10 py-10 text-white">
                <div class="flex flex-col sm:flex-row items-center sm:items-end gap-6">

                    {{-- Avatar producto --}}
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white font-bold text-4xl ring-4 ring-white/20 shadow-2xl">
                            {{ strtoupper(substr($costo->nombre_producto ?? 'P', 0, 1)) }}
                        </div>
                    </div>

                    <div class="flex-1 text-center sm:text-left min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-200/80 mb-1">
                            Estructura de Costos
                        </p>
                        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight break-words">
                            {{ $costo->nombre_producto ?? 'Sin producto' }}
                        </h1>
                        @if($costo->nombre_emprendimiento)
                            <p class="text-amber-100/90 text-sm mt-1 break-words">
                                {{ $costo->nombre_emprendimiento }}
                                @if($costo->tipo_emprendimiento)
                                    · {{ $costo->tipo_emprendimiento }}
                                @endif
                            </p>
                        @endif

                        {{-- Chips de resumen --}}
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mt-4">
                            @if($costo->precio_venta)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-xs font-medium tabular-nums">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Precio: ${{ number_format((float) $costo->precio_venta, 2) }}
                                </span>
                            @endif
                            @if($costo->margen_bruto_pct)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-xs font-medium tabular-nums">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                    </svg>
                                    Margen: {{ number_format((float) $costo->margen_bruto_pct, 1) }}%
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── KPIs DESTACADOS ── --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-slate-200 border-b border-slate-200">
                <div class="bg-white px-6 py-5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Costo Total Unit.</p>
                    <p class="text-xl font-bold text-slate-900 tabular-nums">${{ number_format((float) $costo->costo_total_unitario, 2) }}</p>
                </div>
                <div class="bg-white px-6 py-5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Ganancia Unitaria</p>
                    <p class="text-xl font-bold text-emerald-600 tabular-nums">${{ number_format((float) $costo->ganancia_unitaria, 2) }}</p>
                </div>
                <div class="bg-white px-6 py-5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Ganancia Mensual</p>
                    <p class="text-xl font-bold text-emerald-600 tabular-nums">${{ number_format((float) $costo->ganancia_mensual, 2) }}</p>
                </div>
                <div class="bg-white px-6 py-5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Punto Equilibrio</p>
                    <p class="text-xl font-bold text-amber-600 tabular-nums">{{ number_format((float) $costo->punto_equilibrio_unidades, 0) }} <span class="text-sm font-medium text-slate-400">uds</span></p>
                </div>
            </div>

            {{-- ── CONTENIDO ── --}}
            <div class="p-6 sm:p-10 space-y-10">

                {{-- Información general --}}
                <section>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-amber-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Información General</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @if($costo->tipo_emprendimiento)
                            <div class="bg-slate-50 rounded-xl p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Tipo de Emprendimiento</p>
                                <p class="text-sm font-semibold text-slate-900">{{ $costo->tipo_emprendimiento }}</p>
                            </div>
                        @endif
                        @if($costo->cantidad_vender)
                            <div class="bg-slate-50 rounded-xl p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Cantidad a Vender</p>
                                <p class="text-sm font-semibold text-slate-900 tabular-nums">{{ $costo->cantidad_vender }}</p>
                            </div>
                        @endif
                        @if($costo->periodo_venta)
                            <div class="bg-slate-50 rounded-xl p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Período de Venta</p>
                                <p class="text-sm font-semibold text-slate-900">{{ $costo->periodo_venta }}</p>
                            </div>
                        @endif
                        @if($costo->unidades_estimadas_mes)
                            <div class="bg-slate-50 rounded-xl p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Unidades Estimadas / Mes</p>
                                <p class="text-sm font-semibold text-slate-900 tabular-nums">{{ $costo->unidades_estimadas_mes }}</p>
                            </div>
                        @endif
                    </div>

                    @if($costo->descripcion_producto)
                        <div class="mt-4 bg-slate-50 rounded-xl p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Descripción del Producto</p>
                            <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $costo->descripcion_producto }}</p>
                        </div>
                    @endif
                </section>

                {{-- Costos Variables --}}
                <section>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-amber-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Costos Variables</h2>
                    </div>
                    <div class="bg-slate-50 rounded-xl overflow-hidden border border-slate-100">
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-slate-200">
                                @php
                                    $variables = [
                                        'gasto_materia_prima' => 'Materia Prima',
                                        'gasto_empaque_presentacion' => 'Empaque y Presentación',
                                        'gasto_delivery_transporte' => 'Delivery / Transporte',
                                        'costo_producto_unidad' => 'Costo del Producto (unidad)',
                                        'otros_costos_variables' => 'Otros Costos Variables',
                                    ];
                                @endphp
                                @foreach($variables as $campo => $label)
                                    <tr>
                                        <td class="px-4 py-3 text-slate-600">{{ $label }}</td>
                                        <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums">${{ number_format((float) $costo->$campo, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="bg-amber-50">
                                    <td class="px-4 py-3 font-bold text-amber-900">Costo Variable Unitario</td>
                                    <td class="px-4 py-3 text-right font-bold text-amber-900 tabular-nums">${{ number_format((float) $costo->costo_variable_unitario, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Costos Fijos --}}
                <section>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-amber-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Costos Fijos Mensuales</h2>
                    </div>
                    <div class="bg-slate-50 rounded-xl overflow-hidden border border-slate-100">
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-slate-200">
                                @php
                                    $fijos = [
                                        'gasto_personal' => 'Personal',
                                        'gasto_alquiler_espacio' => 'Alquiler de Espacio',
                                        'gasto_servicios_basicos' => 'Servicios Básicos',
                                        'gasto_herramientas_digitales' => 'Herramientas Digitales',
                                        'gasto_equipamiento_mantenimiento' => 'Equipamiento y Mantenimiento',
                                        'publicidad_marketing' => 'Publicidad / Marketing',
                                        'gastos_administrativos_legales' => 'Gastos Administrativos / Legales',
                                    ];
                                @endphp
                                @foreach($fijos as $campo => $label)
                                    <tr>
                                        <td class="px-4 py-3 text-slate-600">{{ $label }}</td>
                                        <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums">${{ number_format((float) $costo->$campo, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="bg-amber-50">
                                    <td class="px-4 py-3 font-bold text-amber-900">Costo Fijo Mensual</td>
                                    <td class="px-4 py-3 text-right font-bold text-amber-900 tabular-nums">${{ number_format((float) $costo->costo_fijo_mensual, 2) }}</td>
                                </tr>
                                <tr class="bg-amber-50">
                                    <td class="px-4 py-3 font-bold text-amber-900">Costo Fijo Unitario</td>
                                    <td class="px-4 py-3 text-right font-bold text-amber-900 tabular-nums">${{ number_format((float) $costo->costo_fijo_unitario, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Reservas / Ajustes --}}
                @if($costo->porcentaje_mermas || $costo->fondo_imprevistos)
                <section>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-amber-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Reservas y Ajustes</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @if($costo->porcentaje_mermas)
                            <div class="bg-slate-50 rounded-xl p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">% Mermas</p>
                                <p class="text-lg font-bold text-slate-900 tabular-nums">{{ number_format((float) $costo->porcentaje_mermas, 2) }}%</p>
                            </div>
                        @endif
                        @if($costo->fondo_imprevistos)
                            <div class="bg-slate-50 rounded-xl p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Fondo Imprevistos</p>
                                <p class="text-lg font-bold text-slate-900 tabular-nums">${{ number_format((float) $costo->fondo_imprevistos, 2) }}</p>
                            </div>
                        @endif
                    </div>
                </section>
                @endif

                {{-- Análisis Final --}}
                <section>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-amber-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Análisis Final</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <div class="bg-slate-50 rounded-xl p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Margen Deseado</p>
                            <p class="text-lg font-bold text-slate-900 tabular-nums">{{ number_format((float) $costo->margen_ganancia_deseado, 1) }}%</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Costo Total Unitario</p>
                            <p class="text-lg font-bold text-slate-900 tabular-nums">${{ number_format((float) $costo->costo_total_unitario, 2) }}</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Precio de Venta</p>
                            <p class="text-lg font-bold text-slate-900 tabular-nums">${{ number_format((float) $costo->precio_venta, 2) }}</p>
                        </div>
                        <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-100">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-600 mb-1">Ganancia Unitaria</p>
                            <p class="text-lg font-bold text-emerald-700 tabular-nums">${{ number_format((float) $costo->ganancia_unitaria, 2) }}</p>
                        </div>
                        <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-100">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-600 mb-1">Ganancia Mensual</p>
                            <p class="text-lg font-bold text-emerald-700 tabular-nums">${{ number_format((float) $costo->ganancia_mensual, 2) }}</p>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-4 border border-amber-100">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-700 mb-1">Margen Bruto</p>
                            <p class="text-lg font-bold text-amber-700 tabular-nums">{{ number_format((float) $costo->margen_bruto_pct, 1) }}%</p>
                        </div>
                    </div>

                    {{-- Punto de equilibrio destacado --}}
                    <div class="mt-4 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl p-6 text-white">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-100 mb-1">Punto de Equilibrio</p>
                        <div class="flex items-baseline gap-2">
                            <p class="text-3xl font-bold tabular-nums">{{ number_format((float) $costo->punto_equilibrio_unidades, 0) }}</p>
                            <p class="text-sm font-medium text-amber-100">unidades / mes</p>
                        </div>
                        <p class="text-xs text-amber-100/80 mt-1">Necesitas vender esta cantidad para cubrir todos los costos.</p>
                    </div>
                </section>

                {{-- Planilla adjunta --}}
                @if($costo->planilla_path && $costo->planillaExiste())
                <section class="no-print">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1 h-5 rounded-full bg-amber-500"></span>
                        <h2 class="text-lg font-bold text-slate-900">Planilla Adjunta</h2>
                    </div>
                    <a href="{{ $costo->url_planilla }}" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Ver planilla HTML
                    </a>
                </section>
                @endif

            </div>
        </div>

        {{-- Footer sutil --}}
        <p class="mt-10 text-center text-xs text-slate-400">
            Generador de Proyectos · Estructura de costos
        </p>
    </div>
</div>
@endsection