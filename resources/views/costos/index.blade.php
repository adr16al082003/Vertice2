@extends('layouts.generador')

@section('content')
<div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">

        {{-- ══════════ HEADER ══════════ --}}
        <div class="mb-10 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">
                        Análisis Financiero
                    </span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">
                    Estructuras de Costos
                </h1>
                <p class="mt-2 text-slate-500 text-sm sm:text-base max-w-lg">
                    Repositorio de análisis de costos generados. Consulta márgenes, precios y puntos de equilibrio.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                {{-- Volver al inicio --}}
                <a href="{{ url('/') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg border border-slate-200 hover:border-slate-300 transition-all duration-200 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Volver al inicio
                </a>
                {{-- Nuevo análisis --}}
                <a href="{{ route('estructura-costos.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg transition-all duration-200 shadow-sm hover:shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nuevo Análisis
                </a>
            </div>
        </div>

        {{-- ══════════ BARRA DE MÉTRICAS ══════════ --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-px bg-slate-200 rounded-xl overflow-hidden border border-slate-200 mb-8">
            <div class="bg-white px-6 py-5">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Total</p>
                <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ $costos->total() }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ $costos->total() === 1 ? 'análisis' : 'análisis' }}</p>
            </div>
            <div class="bg-white px-6 py-5">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Página</p>
                <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ $costos->currentPage() }}<span class="text-base text-slate-400 font-medium"> / {{ $costos->lastPage() }}</span></p>
                <p class="text-xs text-slate-500 mt-0.5">Mostrando {{ $costos->firstItem() ?? 0 }}–{{ $costos->lastItem() ?? 0 }}</p>
            </div>
            <div class="bg-white px-6 py-5">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Última actualización</p>
                <p class="text-2xl font-bold text-slate-900 tabular-nums">
                    {{ optional($costos->first())->updated_at?->format('d M') ?? '—' }}
                </p>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ optional($costos->first())->updated_at?->format('Y') ?? 'Sin registros' }}
                </p>
            </div>
        </div>

        {{-- ══════════ LISTA DE ESTRUCTURAS ══════════ --}}
        @if($costos->count() > 0)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

                {{-- Cabecera de tabla (desktop) --}}
                <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <div class="col-span-4">Producto / Emprendimiento</div>
                    <div class="col-span-2 text-right">Precio Venta</div>
                    <div class="col-span-2 text-right">Ganancia Unit.</div>
                    <div class="col-span-2 text-right">Margen</div>
                    <div class="col-span-2 text-right">Acciones</div>
                </div>

                <ul class="divide-y divide-slate-100">
                    @foreach($costos as $costo)
                        <li class="group hover:bg-slate-50/80 transition-colors duration-150">
                            <div class="px-6 py-4 grid grid-cols-1 md:grid-cols-12 gap-4 md:items-center">

                                {{-- Producto + Emprendimiento --}}
                                <div class="md:col-span-4 flex items-center gap-4 min-w-0">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-white font-bold text-sm shadow-sm ring-1 ring-amber-500/20">
                                        {{ strtoupper(substr($costo->nombre_producto ?? 'P', 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold text-slate-900 truncate">
                                            {{ $costo->nombre_producto ?? 'Sin producto' }}
                                        </h3>
                                        <p class="text-xs text-slate-500 truncate mt-0.5">
                                            {{ $costo->nombre_emprendimiento ?? 'Sin emprendimiento' }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Precio de venta --}}
                                <div class="md:col-span-2 md:text-right">
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 md:hidden mb-0.5">Precio venta</p>
                                    <p class="text-sm font-bold text-slate-900 tabular-nums">
                                        ${{ number_format((float) $costo->precio_venta, 2) }}
                                    </p>
                                </div>

                                {{-- Ganancia unitaria --}}
                                <div class="md:col-span-2 md:text-right">
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 md:hidden mb-0.5">Ganancia unit.</p>
                                    <p class="text-sm font-semibold text-emerald-600 tabular-nums">
                                        ${{ number_format((float) $costo->ganancia_unitaria, 2) }}
                                    </p>
                                </div>

                                {{-- Margen --}}
                                <div class="md:col-span-2 md:text-right">
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 md:hidden mb-0.5">Margen</p>
                                    @if($costo->margen_bruto_pct)
                                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-md border border-amber-100 tabular-nums">
                                            {{ number_format((float) $costo->margen_bruto_pct, 1) }}%
                                        </span>
                                    @else
                                        <span class="text-slate-300 italic text-sm">—</span>
                                    @endif
                                </div>

                                {{-- Botones Ver / Eliminar --}}
                                <div class="md:col-span-2 flex items-center md:justify-end gap-2">
                                    <a href="{{ route('costos.show', $costo->id) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-amber-600 hover:text-white hover:bg-amber-600 border border-amber-200 hover:border-amber-600 rounded-lg transition-all duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Ver
                                    </a>

                                    <button type="button"
                                            data-id="{{ $costo->id }}"
                                            data-nombre="{{ $costo->nombre_producto ?? 'Sin producto' }}"
                                            onclick="abrirModalEliminar(this.dataset.id, this.dataset.nombre)"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-red-600 hover:text-white hover:bg-red-600 border border-red-200 hover:border-red-600 rounded-lg transition-all duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Eliminar
                                    </button>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- ══════════ PAGINACIÓN PERSONALIZADA ══════════ --}}
            @if($costos->hasPages())
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 bg-white border border-slate-200 rounded-xl shadow-sm">
                <p class="text-xs text-slate-500">
                    Mostrando
                    <span class="font-semibold text-slate-700">{{ $costos->firstItem() }}</span>
                    –
                    <span class="font-semibold text-slate-700">{{ $costos->lastItem() }}</span>
                    de
                    <span class="font-semibold text-slate-700">{{ $costos->total() }}</span>
                    registros
                </p>

                <nav class="flex items-center gap-1" aria-label="Pagination">
                    {{-- Anterior --}}
                    @if($costos->onFirstPage())
                        <span class="inline-flex items-center justify-center w-9 h-9 text-slate-300 border border-slate-200 rounded-lg cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </span>
                    @else
                        <a href="{{ $costos->previousPageUrl() }}"
                           class="inline-flex items-center justify-center w-9 h-9 text-slate-600 hover:text-white hover:bg-slate-900 border border-slate-200 hover:border-slate-900 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    @endif

                    {{-- Números de página --}}
                    @foreach($costos->getUrlRange(max(1, $costos->currentPage() - 2), min($costos->lastPage(), $costos->currentPage() + 2)) as $page => $url)
                        @if($page == $costos->currentPage())
                            <span class="inline-flex items-center justify-center w-9 h-9 text-white bg-slate-900 font-semibold text-sm rounded-lg">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex items-center justify-center w-9 h-9 text-slate-600 hover:text-white hover:bg-slate-900 border border-slate-200 hover:border-slate-900 text-sm font-medium rounded-lg transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Siguiente --}}
                    @if($costos->hasMorePages())
                        <a href="{{ $costos->nextPageUrl() }}"
                           class="inline-flex items-center justify-center w-9 h-9 text-slate-600 hover:text-white hover:bg-slate-900 border border-slate-200 hover:border-slate-900 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <span class="inline-flex items-center justify-center w-9 h-9 text-slate-300 border border-slate-200 rounded-lg cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    @endif
                </nav>
            </div>
            @endif
        @else
            {{-- ══════════ ESTADO VACÍO ══════════ --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-16 text-center">
                <div class="mx-auto w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 7h6m-6 4h6m-6 4h4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-900 mb-1.5">Sin estructuras de costos registradas</h3>
                <p class="text-sm text-slate-500 mb-8 max-w-sm mx-auto">
                    Aún no se ha generado ningún análisis de costos. Comienza creando el primero.
                </p>
                <a href="{{ route('estructura-costos.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Crear primer análisis
                </a>
            </div>
        @endif

        {{-- Footer sutil --}}
        <p class="mt-10 text-center text-xs text-slate-400">
            Generador de Proyectos · Estructuras de costos
        </p>
    </div>
</div>

{{-- ══════════ MODAL DE CONFIRMACIÓN DE ELIMINACIÓN ══════════ --}}
<div id="modalEliminar" class="fixed inset-0 z-50 hidden items-center justify-center p-4" aria-modal="true" role="dialog">
    {{-- Overlay --}}
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="cerrarModalEliminar()"></div>

    {{-- Contenido --}}
    <div class="relative bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6 transform transition-all">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <h3 class="text-lg font-bold text-slate-900">¿Seguro que deseas eliminar?</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Estás a punto de eliminar el análisis
                    <span id="modalNombreCv" class="font-semibold text-slate-700"></span>.
                    Esta acción no se puede deshacer.
                </p>
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
            <button type="button"
                    onclick="cerrarModalEliminar()"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg border border-slate-200 hover:border-slate-300 transition-colors">
                Cancelar
            </button>

            <form id="formEliminar" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Sí, eliminar
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ══════════ SCRIPT DEL MODAL ══════════ --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEliminar = document.getElementById('modalEliminar');
        const formEliminar  = document.getElementById('formEliminar');
        const modalNombreCv = document.getElementById('modalNombreCv');

        window.abrirModalEliminar = function (id, nombre) {
            formEliminar.action = "{{ url('costos') }}/" + id;
            modalNombreCv.textContent = nombre;
            modalEliminar.classList.remove('hidden');
            modalEliminar.classList.add('flex');
            document.body.style.overflow = 'hidden';
        };

        window.cerrarModalEliminar = function () {
            modalEliminar.classList.add('hidden');
            modalEliminar.classList.remove('flex');
            document.body.style.overflow = '';
        };

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') window.cerrarModalEliminar();
        });
    });
</script>
@endsection