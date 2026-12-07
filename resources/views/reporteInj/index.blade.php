@extends('layouts.primero')

@section('content')

<div class="container mx-auto px-4 py-6">

    {{-- Cabecera --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Reportes de Registros INJ</h1>
            <p class="text-sm text-gray-600 mt-1">Estadísticas generales de los proyectos registrados</p>
        </div>
    </div>

    {{-- Numerador grande: Total de Proyectos --}}
    <div class="grid grid-cols-1 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100 flex items-center justify-center">
            <div class="text-center">
                <p class="text-gray-500 text-sm uppercase tracking-wider">Total de Proyectos Registrados</p>
                <p class="text-6xl font-bold text-blue-800 mt-2">{{ $totalProyectos }}</p>
                <div class="mt-4 h-1 w-24 bg-blue-200 mx-auto rounded-full"></div>
            </div>
        </div>
    </div>

    {{-- Gráficos de Barras --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Barra 1: Proyectos por Estatus --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <span class="w-2 h-6 bg-indigo-600 rounded-full mr-3"></span>
                Proyectos por Estatus
            </h2>
            <div id="chartEstatus" class="w-full h-80"></div>
        </div>

        {{-- Barra 2: Proyectos por Tipo --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <span class="w-2 h-6 bg-rose-600 rounded-full mr-3"></span>
                Proyectos por Tipo
            </h2>
            <div id="chartTipos" class="w-full h-80"></div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof ApexCharts === 'undefined') {
            console.error('ApexCharts no está cargado');
            return;
        }

        // ========== GRÁFICO 1: PROYECTOS POR ESTATUS ==========
        var estatusData = JSON.parse('@json($conteoEstatus)');
        var estatusLabels = Object.keys(estatusData);
        var estatusSeries = Object.values(estatusData);

        if (estatusLabels.length > 0) {
            var estatusOptions = {
                series: [{
                    name: 'Proyectos',
                    data: estatusSeries
                }],
                chart: {
                    type: 'bar',
                    height: 320,
                    toolbar: { show: true }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        columnWidth: '50%',
                        distributed: true // Colores diferentes por barra
                    }
                },
                colors: ['#f59e0b', '#10b981', '#ef4444', '#3b82f6'], // pendiente, aprobado, rechazado, procesando
                dataLabels: {
                    enabled: true,
                    offsetY: -20,
                    style: { fontSize: '14px', fontWeight: 'bold', colors: ['#333'] }
                },
                xaxis: {
                    categories: estatusLabels,
                    labels: { style: { fontSize: '13px', fontWeight: 500 } }
                },
                yaxis: {
                    title: { text: 'Cantidad de Proyectos', style: { fontSize: '12px', fontWeight: 500 } },
                    min: 0,
                    forceNiceScale: true,
                    tickAmount: 5
                },
                grid: {
                    borderColor: '#e5e7eb',
                    strokeDashArray: 4,
                    xaxis: { lines: { show: false } }
                },
                tooltip: {
                    y: { formatter: function(val) { return val + " proyectos"; } }
                },
                legend: { show: false }
            };
            new ApexCharts(document.querySelector("#chartEstatus"), estatusOptions).render();
        }

        // ========== GRÁFICO 2: PROYECTOS POR TIPO ==========
        var tiposData = JSON.parse('@json($conteoTipos)');
        var tiposLabels = Object.keys(tiposData);
        var tiposSeries = Object.values(tiposData);

        if (tiposLabels.length > 0) {
            var tiposOptions = {
                series: [{
                    name: 'Proyectos',
                    data: tiposSeries
                }],
                chart: {
                    type: 'bar',
                    height: 320,
                    toolbar: { show: true }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        columnWidth: '50%',
                        distributed: true
                    }
                },
                colors: ['#3b82f6', '#8b5cf6', '#ec4899', '#f97316'],
                dataLabels: {
                    enabled: true,
                    offsetY: -20,
                    style: { fontSize: '14px', fontWeight: 'bold', colors: ['#333'] }
                },
                xaxis: {
                    categories: tiposLabels,
                    labels: { style: { fontSize: '13px', fontWeight: 500 } }
                },
                yaxis: {
                    title: { text: 'Cantidad de Proyectos', style: { fontSize: '12px', fontWeight: 500 } },
                    min: 0,
                    forceNiceScale: true,
                    tickAmount: 5
                },
                grid: {
                    borderColor: '#e5e7eb',
                    strokeDashArray: 4,
                    xaxis: { lines: { show: false } }
                },
                tooltip: {
                    y: { formatter: function(val) { return val + " proyectos"; } }
                },
                legend: { show: false }
            };
            new ApexCharts(document.querySelector("#chartTipos"), tiposOptions).render();
        }
    });
</script>
@endpush

@endsection