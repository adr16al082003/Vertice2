@extends('layouts.costos')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4">

    @if(session('success'))
        <div class="mb-6 bg-emerald-500/20 border border-emerald-500 text-emerald-200 rounded-lg p-4">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="bg-slate-800/60 rounded-2xl border border-slate-700 p-8">

        <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-cyan-300">{{ $estructuraCosto->nombre_producto }}</h1>
                @if($estructuraCosto->nombre_emprendimiento)
                    <p class="text-slate-400">{{ $estructuraCosto->nombre_emprendimiento }}</p>
                @endif
                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs
                    @if($estructuraCosto->tipo_emprendimiento === 'productor') bg-emerald-500/20 text-emerald-300
                    @elseif($estructuraCosto->tipo_emprendimiento === 'vendedor') bg-amber-500/20 text-amber-300
                    @else bg-fuchsia-500/20 text-fuchsia-300 @endif">
                    {{ ucfirst($estructuraCosto->tipo_emprendimiento) }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="imprimirPlanilla()"
                        class="px-5 py-2.5 rounded-lg bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-400 hover:to-blue-400 font-semibold text-sm shadow-lg transition">
                    🖨️ Imprimir / Guardar como PDF
                </button>
            </div>
        </div>

        {{-- SELECTOR --}}
        <div class="mb-6 bg-slate-900/60 rounded-2xl border border-slate-700 p-5">
            <h3 class="text-sm font-semibold text-slate-300 mb-3">🎨 Estilo y Formato de la Planilla</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Selecciona un diseño:</label>
                    <select id="selector-estilo"
                            class="w-full bg-slate-800 border-2 border-slate-600 rounded-xl px-4 py-3 text-slate-100 font-medium focus:border-cyan-400 focus:outline-none transition cursor-pointer">
                        <option value="verde">🌿 Corporativo Verde — 2 columnas</option>
                        <option value="azul">💎 Ejecutivo Azul — 2 columnas</option>
                        <option value="vino">🍷 Elegante Vino — 2 columnas</option>
                        <option value="tierra">🏜️ Cálido Tierra — 2 columnas</option>
                        <option value="menta">🌱 Fresco Menta — 2 columnas</option>
                        <option value="grafito">⚫ Sobrio Grafito — 2 columnas</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <p class="text-xs text-slate-400 leading-relaxed">
                        💡 Todos los diseños usan <strong class="text-cyan-300">2 columnas</strong> con variaciones de color y detalles.
                        El formato elegido se usará al imprimir / guardar como PDF.
                    </p>
                </div>
            </div>
        </div>

        {{-- MÉTRICAS RESUMEN --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-center mb-8">
            <div class="bg-slate-900/70 rounded-xl p-4">
                <p class="text-xs text-slate-400">Costo Unitario</p>
                <p class="text-xl font-bold text-rose-300">${{ number_format($estructuraCosto->costo_total_unitario, 2) }}</p>
            </div>
            <div class="bg-slate-900/70 rounded-xl p-4">
                <p class="text-xs text-slate-400">Ganancia Unitaria</p>
                <p class="text-xl font-bold text-emerald-300">${{ number_format($estructuraCosto->ganancia_unitaria, 2) }}</p>
            </div>
            <div class="bg-slate-900/70 rounded-xl p-4">
                <p class="text-xs text-slate-400">Margen</p>
                <p class="text-xl font-bold text-cyan-300">{{ $estructuraCosto->margen_ganancia_deseado }}%</p>
            </div>
            <div class="bg-indigo-900/70 ring-2 ring-indigo-400 rounded-xl p-4">
                <p class="text-xs text-slate-300">💵 Precio de Venta</p>
                <p class="text-2xl font-extrabold text-indigo-200">${{ number_format($estructuraCosto->precio_venta, 2) }}</p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div class="bg-slate-900/60 rounded-xl p-5">
                <h3 class="font-semibold text-emerald-300 mb-3">Costos Variables</h3>
                <ul class="text-sm space-y-1">
                    <li class="flex justify-between"><span>Materia Prima:</span><span>${{ number_format($estructuraCosto->gasto_materia_prima, 2) }}</span></li>
                    <li class="flex justify-between"><span>Empaque:</span><span>${{ number_format($estructuraCosto->gasto_empaque_presentacion, 2) }}</span></li>
                    <li class="flex justify-between"><span>Delivery:</span><span>${{ number_format($estructuraCosto->gasto_delivery_transporte, 2) }}</span></li>
                    <li class="flex justify-between"><span>Costo Producto/Unidad:</span><span>${{ number_format($estructuraCosto->costo_producto_unidad, 2) }}</span></li>
                    <li class="flex justify-between"><span>Otros:</span><span>${{ number_format($estructuraCosto->otros_costos_variables, 2) }}</span></li>
                    <li class="flex justify-between text-emerald-300 font-bold pt-2 border-t border-slate-700 mt-2">
                        <span>CVU (+{{ $estructuraCosto->porcentaje_mermas }}% mermas):</span>
                        <span>${{ number_format($estructuraCosto->costo_variable_unitario, 2) }}</span>
                    </li>
                </ul>
            </div>

            <div class="bg-slate-900/60 rounded-xl p-5">
                <h3 class="font-semibold text-amber-300 mb-3">Gastos Fijos Mensuales</h3>
                <ul class="text-sm space-y-1">
                    <li class="flex justify-between"><span>Personal:</span><span>${{ number_format($estructuraCosto->gasto_personal, 2) }}</span></li>
                    <li class="flex justify-between"><span>Alquiler:</span><span>${{ number_format($estructuraCosto->gasto_alquiler_espacio, 2) }}</span></li>
                    <li class="flex justify-between"><span>Servicios Básicos:</span><span>${{ number_format($estructuraCosto->gasto_servicios_basicos, 2) }}</span></li>
                    <li class="flex justify-between"><span>Herramientas Digitales:</span><span>${{ number_format($estructuraCosto->gasto_herramientas_digitales, 2) }}</span></li>
                    <li class="flex justify-between"><span>Equipamiento/Mant.:</span><span>${{ number_format($estructuraCosto->gasto_equipamiento_mantenimiento, 2) }}</span></li>
                    <li class="flex justify-between"><span>Marketing:</span><span>${{ number_format($estructuraCosto->publicidad_marketing, 2) }}</span></li>
                    <li class="flex justify-between"><span>Legales/Admin:</span><span>${{ number_format($estructuraCosto->gastos_administrativos_legales, 2) }}</span></li>
                    <li class="flex justify-between"><span>Imprevistos:</span><span>${{ number_format($estructuraCosto->fondo_imprevistos, 2) }}</span></li>
                    <li class="flex justify-between text-amber-300 font-bold pt-2 border-t border-slate-700 mt-2">
                        <span>CFM Total:</span><span>${{ number_format($estructuraCosto->costo_fijo_mensual, 2) }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-center">
            <div class="bg-slate-900/70 rounded-xl p-4">
                <p class="text-xs text-slate-400">Unidades/mes</p>
                <p class="text-lg font-bold text-cyan-300">{{ number_format($estructuraCosto->unidades_estimadas_mes) }}</p>
            </div>
            <div class="bg-slate-900/70 rounded-xl p-4">
                <p class="text-xs text-slate-400">Ganancia Mensual</p>
                <p class="text-lg font-bold text-emerald-300">${{ number_format($estructuraCosto->ganancia_mensual, 2) }}</p>
            </div>
            <div class="bg-slate-900/70 rounded-xl p-4">
                <p class="text-xs text-slate-400">Punto de Equilibrio</p>
                <p class="text-lg font-bold text-amber-300">{{ number_format($estructuraCosto->punto_equilibrio_unidades) }} uds</p>
            </div>
            <div class="bg-slate-900/70 rounded-xl p-4">
                <p class="text-xs text-slate-400">Margen Bruto</p>
                <p class="text-lg font-bold text-fuchsia-300">{{ number_format($estructuraCosto->margen_bruto_pct, 2) }}%</p>
            </div>
        </div>

        <div class="mt-8 flex justify-center gap-3">
            <a href="{{ route('estructura-costos.index') }}"
               class="px-6 py-3 rounded-lg bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 font-semibold">
                ➕ Nueva Estructura
            </a>
        </div>
    </div>
</div>

{{-- PLANILLA OCULTA --}}
<div id="planilla-imprimible" class="planilla-oculta tema-verde">
    <div class="planilla-container">

        <div class="planilla-header">
            <h1>{{ $estructuraCosto->nombre_producto }}</h1>
            @if($estructuraCosto->nombre_emprendimiento)
                <p>{{ $estructuraCosto->nombre_emprendimiento }}</p>
            @endif
            <span class="planilla-badge">{{ strtoupper($estructuraCosto->tipo_emprendimiento) }}</span>
        </div>

        <table class="planilla-info">
            <tr>
                <td>Unidades a vender / mes</td>
                <td>{{ number_format($estructuraCosto->unidades_estimadas_mes) }}</td>
            </tr>
            @if($estructuraCosto->descripcion_producto)
            <tr>
                <td>Descripción</td>
                <td>{{ $estructuraCosto->descripcion_producto }}</td>
            </tr>
            @endif
        </table>

        {{-- 2 COLUMNAS --}}
        <div class="planilla-body">

            <div class="planilla-section planilla-bloque-variable">
                <div class="planilla-section-title">1. COSTOS VARIABLES (por período)</div>
                <table>
                    <tr><td>Costo en Materia Prima / Insumos</td><td>${{ number_format($estructuraCosto->gasto_materia_prima, 2) }}</td></tr>
                    <tr><td>Costo en Empaques y Presentación</td><td>${{ number_format($estructuraCosto->gasto_empaque_presentacion, 2) }}</td></tr>
                    <tr><td>Costo en Delivery / Transporte</td><td>${{ number_format($estructuraCosto->gasto_delivery_transporte, 2) }}</td></tr>
                    <tr><td>Costo del Producto por Unidad</td><td>${{ number_format($estructuraCosto->costo_producto_unidad, 2) }}</td></tr>
                    <tr><td>Otros Costos Variables</td><td>${{ number_format($estructuraCosto->otros_costos_variables, 2) }}</td></tr>
                    <tr class="planilla-total">
                        <td>Costo Variable Unitario (+{{ $estructuraCosto->porcentaje_mermas }}% mermas)</td>
                        <td>${{ number_format($estructuraCosto->costo_variable_unitario, 2) }}</td>
                    </tr>
                </table>
            </div>

            <div class="planilla-section planilla-bloque-fijo">
                <div class="planilla-section-title">2. GASTOS FIJOS MENSUALES</div>
                <table>
                    <tr><td>Gasto del Personal Trabajador</td><td>${{ number_format($estructuraCosto->gasto_personal, 2) }}</td></tr>
                    <tr><td>Gasto en Alquiler de Espacio</td><td>${{ number_format($estructuraCosto->gasto_alquiler_espacio, 2) }}</td></tr>
                    <tr><td>Gastos en Servicios Básicos</td><td>${{ number_format($estructuraCosto->gasto_servicios_basicos, 2) }}</td></tr>
                    <tr><td>Gastos en Herramientas Digitales</td><td>${{ number_format($estructuraCosto->gasto_herramientas_digitales, 2) }}</td></tr>
                    <tr><td>Gastos de Equipamiento y Mantenimiento</td><td>${{ number_format($estructuraCosto->gasto_equipamiento_mantenimiento, 2) }}</td></tr>
                    <tr><td>Publicidad y Marketing</td><td>${{ number_format($estructuraCosto->publicidad_marketing, 2) }}</td></tr>
                    <tr><td>Gastos Administrativos y Legales</td><td>${{ number_format($estructuraCosto->gastos_administrativos_legales, 2) }}</td></tr>
                    <tr><td>Fondo de Imprevistos</td><td>${{ number_format($estructuraCosto->fondo_imprevistos, 2) }}</td></tr>
                    <tr class="planilla-total">
                        <td>COSTO FIJO MENSUAL TOTAL</td>
                        <td>${{ number_format($estructuraCosto->costo_fijo_mensual, 2) }}</td>
                    </tr>
                </table>
            </div>

        </div>

        {{-- RESULTADOS --}}
        <div class="planilla-resultados-title">3. RESULTADOS</div>
        <div class="planilla-resultados">

            <table class="planilla-resultado-grid">
                <tr>
                    <td>
                        <div class="planilla-label">Costo Fijo Unitario</div>
                        <div class="planilla-value">${{ number_format($estructuraCosto->costo_fijo_unitario, 2) }}</div>
                    </td>
                    <td>
                        <div class="planilla-label">Costo Total Unitario</div>
                        <div class="planilla-value">${{ number_format($estructuraCosto->costo_total_unitario, 2) }}</div>
                    </td>
                    <td>
                        <div class="planilla-label">Margen Deseado</div>
                        <div class="planilla-value">{{ $estructuraCosto->margen_ganancia_deseado }}%</div>
                    </td>
                    <td class="planilla-destacado">
                        <div class="planilla-label">Precio de Venta</div>
                        <div class="planilla-value">${{ number_format($estructuraCosto->precio_venta, 2) }}</div>
                    </td>
                </tr>
            </table>

            <table class="planilla-resultado-grid planilla-resultado-secundario">
                <tr>
                    <td>
                        <div class="planilla-label">Ganancia Unitaria</div>
                        <div class="planilla-value">${{ number_format($estructuraCosto->ganancia_unitaria, 2) }}</div>
                    </td>
                    <td>
                        <div class="planilla-label">Ganancia Mensual Est.</div>
                        <div class="planilla-value">${{ number_format($estructuraCosto->ganancia_mensual, 2) }}</div>
                    </td>
                    <td>
                        <div class="planilla-label">Punto de Equilibrio</div>
                        <div class="planilla-value">{{ number_format($estructuraCosto->punto_equilibrio_unidades) }} uds</div>
                    </td>
                    <td>
                        <div class="planilla-label">Margen Bruto</div>
                        <div class="planilla-value">{{ number_format($estructuraCosto->margen_bruto_pct, 2) }}%</div>
                    </td>
                </tr>
            </table>

        </div>

        <div class="planilla-footer">
            Planilla generada automáticamente el {{ now()->format('d/m/Y H:i') }}<br>
            Estructura de Costos Profesional
        </div>
    </div>
</div>

<style>
    /* ============================================ */
    /* VARIABLES POR TEMA (todos 2 columnas)        */
    /* ============================================ */
    #planilla-imprimible {
        --pl-primary: #10b981;
        --pl-primary-dark: #064e3b;
        --pl-primary-light: #d1fae5;
        --pl-text: #1e293b;
        --pl-text-muted: #64748b;
        --pl-border: #a7f3d0;
        --pl-border-soft: #d1fae5;
        --pl-total-bg: #ecfdf5;
        --pl-info-bg: #f0fdf4;
    }

    /* CORPORATIVO VERDE */
    #planilla-imprimible.tema-verde {
        --pl-primary: #10b981; --pl-primary-dark: #064e3b; --pl-primary-light: #d1fae5;
        --pl-text: #1e293b; --pl-text-muted: #64748b;
        --pl-border: #a7f3d0; --pl-border-soft: #d1fae5;
        --pl-total-bg: #ecfdf5; --pl-info-bg: #f0fdf4;
    }

    /* EJECUTIVO AZUL */
    #planilla-imprimible.tema-azul {
        --pl-primary: #3b82f6; --pl-primary-dark: #1e3a8a; --pl-primary-light: #dbeafe;
        --pl-text: #1e293b; --pl-text-muted: #64748b;
        --pl-border: #93c5fd; --pl-border-soft: #dbeafe;
        --pl-total-bg: #eff6ff; --pl-info-bg: #f0f9ff;
    }

    /* ELEGANTE VINO */
    #planilla-imprimible.tema-vino {
        --pl-primary: #b91c1c; --pl-primary-dark: #7f1d1d; --pl-primary-light: #fee2e2;
        --pl-text: #1e293b; --pl-text-muted: #78716c;
        --pl-border: #fca5a5; --pl-border-soft: #fee2e2;
        --pl-total-bg: #fef2f2; --pl-info-bg: #fff1f2;
    }

    /* CÁLIDO TIERRA */
    #planilla-imprimible.tema-tierra {
        --pl-primary: #b45309; --pl-primary-dark: #78350f; --pl-primary-light: #fde68a;
        --pl-text: #292524; --pl-text-muted: #78716c;
        --pl-border: #fcd34d; --pl-border-soft: #fde68a;
        --pl-total-bg: #fffbeb; --pl-info-bg: #fefce8;
    }

    /* FRESCO MENTA */
    #planilla-imprimible.tema-menta {
        --pl-primary: #14b8a6; --pl-primary-dark: #134e4a; --pl-primary-light: #ccfbf1;
        --pl-text: #1e293b; --pl-text-muted: #64748b;
        --pl-border: #5eead4; --pl-border-soft: #ccfbf1;
        --pl-total-bg: #f0fdfa; --pl-info-bg: #ecfeff;
    }

    /* SOBRIO GRAFITO */
    #planilla-imprimible.tema-grafito {
        --pl-primary: #64748b; --pl-primary-dark: #1e293b; --pl-primary-light: #e2e8f0;
        --pl-text: #0f172a; --pl-text-muted: #64748b;
        --pl-border: #cbd5e1; --pl-border-soft: #e2e8f0;
        --pl-total-bg: #f1f5f9; --pl-info-bg: #f8fafc;
    }

    .planilla-oculta { display: none; }

    @media print {
        body * { visibility: hidden; }

        #planilla-imprimible,
        #planilla-imprimible * { visibility: visible; }

        #planilla-imprimible {
            display: block !important;
            position: absolute;
            top: 0; left: 0;
            width: 100%;
            background: white;
            padding: 20px;
        }

        @page { size: A4 portrait; margin: 15mm; }
    }

    /* ================================ */
    /* ESTILOS BASE                     */
    /* ================================ */
    .planilla-container {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 12px;
        color: var(--pl-text);
        max-width: 800px;
        margin: 0 auto;
    }

    .planilla-header {
        text-align: center;
        border-bottom: 3px solid var(--pl-primary);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    .planilla-header h1 { font-size: 22px; color: var(--pl-primary-dark); margin: 0 0 5px 0; }
    .planilla-header p { color: var(--pl-text-muted); font-size: 13px; margin: 0; }
    .planilla-badge {
        display: inline-block;
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: bold;
        color: white;
        background: var(--pl-primary);
        margin-top: 8px;
        letter-spacing: 0.5px;
    }

    .planilla-info {
        width: 100%;
        margin-bottom: 18px;
        border-collapse: collapse;
    }
    .planilla-info td {
        padding: 8px 12px;
        border: 1px solid var(--pl-border);
        font-size: 12px;
        color: var(--pl-text);
    }
    .planilla-info td:first-child {
        background: var(--pl-info-bg);
        font-weight: 600;
        width: 30%;
        color: var(--pl-text-muted);
    }

    /* ============================================ */
    /* LAYOUT SIEMPRE EN 2 COLUMNAS                 */
    /* ============================================ */
    .planilla-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        align-items: start;
    }

    .planilla-section {
        margin-bottom: 16px;
        border: 1px solid var(--pl-border);
        border-radius: 6px;
        overflow: hidden;
    }
    .planilla-section-title {
        background: var(--pl-primary-dark);
        color: white;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 0.3px;
    }
    .planilla-section table { width: 100%; border-collapse: collapse; }
    .planilla-section table td {
        padding: 7px 14px;
        border-bottom: 1px solid var(--pl-border-soft);
        font-size: 12px;
        color: var(--pl-text);
    }
    .planilla-section table td:last-child {
        text-align: right;
        font-weight: 600;
        width: 25%;
        color: var(--pl-primary-dark);
    }
    .planilla-section table tr:last-child td { border-bottom: none; }
    .planilla-section table tr.planilla-total td {
        background: var(--pl-total-bg);
        font-weight: bold;
        border-top: 2px solid var(--pl-primary-dark);
    }

    .planilla-resultados-title {
        background: var(--pl-primary-dark);
        color: white;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: bold;
        border-radius: 6px 6px 0 0;
        margin-top: 16px;
    }

    .planilla-resultado-grid { width: 100%; border-collapse: collapse; }
    .planilla-resultado-grid td {
        padding: 14px 8px;
        border: 2px solid var(--pl-primary);
        text-align: center;
        width: 25%;
    }
    .planilla-label {
        font-size: 10px; color: var(--pl-text-muted);
        text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;
    }
    .planilla-value {
        font-size: 17px; font-weight: bold;
        color: var(--pl-primary-dark); margin-top: 5px;
    }
    .planilla-destacado { background: var(--pl-primary); }
    .planilla-destacado .planilla-value { color: white; }
    .planilla-destacado .planilla-label { color: var(--pl-primary-light); }

    .planilla-footer {
        margin-top: 25px;
        padding-top: 15px;
        border-top: 1px solid var(--pl-border);
        text-align: center;
        font-size: 10px;
        color: var(--pl-text-muted);
        line-height: 1.6;
    }

    #selector-estilo option { background: #1e293b; color: #f1f5f9; }
</style>

<script>
    function imprimirPlanilla() {
        window.print();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const selector = document.getElementById('selector-estilo');
        const planilla = document.getElementById('planilla-imprimible');

        const TEMAS = ['verde', 'azul', 'vino', 'tierra', 'menta', 'grafito'];

        function aplicarEstilo(valor) {
            TEMAS.forEach(t => planilla.classList.remove('tema-' + t));
            planilla.classList.add('tema-' + valor);
        }

        aplicarEstilo(selector.value);

        selector.addEventListener('change', function () {
            aplicarEstilo(this.value);
        });
    });
</script>

@endsection