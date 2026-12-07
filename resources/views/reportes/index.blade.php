@extends('layouts.primero')

@section('content')

<div class="container mx-auto px-4 py-6">
    {{-- Cabecera --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Panel de Administración</h1>
            <p class="text-sm text-gray-600 mt-1">Gestión de los Programas</p>
        </div>
    </div>

    {{-- Sección de Gráficos --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        {{-- Tarjeta de Gráfico de Dona --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <span class="w-2 h-6 bg-rose-600 rounded-full mr-3"></span>
                Cantidad de proyectos por Programa
            </h2>
            <div id="chartDonut" class="w-full h-80"></div>
        </div>
        
        {{-- Puedes agregar otra tarjeta aquí para más KPIs --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 flex items-center justify-center">
            <div class="text-center">
                <p class="text-gray-500 text-sm uppercase tracking-wider">Total de Participantes</p>
                <p class="text-5xl font-bold text-rose-800 mt-2">{{ $totalParticipantes ?? 0 }}</p>
                <div class="mt-4 h-1 w-20 bg-rose-200 mx-auto rounded-full"></div>
            </div>
        </div>
    </div>
</div>

{{-- Sección de conuco joven --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        {{-- Tarjeta de Gráfico de Columnas --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <span class="w-2 h-6 bg-emerald-600 rounded-full mr-3"></span>
                Cantidad de Proyectos Registrados por el Programa Manos Al Campo 
            </h2>
            <div id="chartColumnConuco" class="w-full h-80"></div>
        </div>
        
        {{-- Tarjeta de Total --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 flex items-center justify-center">
            <div class="text-center">
                <p class="text-gray-500 text-sm uppercase tracking-wider">Total Manos Al Campo</p>
                <p class="text-5xl font-bold text-emerald-800 mt-2">{{ $totalConuco ?? 0 }}</p>
                <div class="mt-4 h-1 w-20 bg-emerald-200 mx-auto rounded-full"></div>
            </div>
        </div>
    </div>

{{-- Sección de emprender --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        {{-- Tarjeta de Gráfico de Columnas --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <span class="w-2 h-6 bg-cyan-600 rounded-full mr-3"></span>
                Cantidad de emprendimientos Registrados por el Programa Crear y Crecer 
            </h2>
            <div id="chartColumnEmprender" class="w-full h-80"></div>
        </div>
        
        {{-- Tarjeta de Total --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 flex items-center justify-center">
            <div class="text-center">
                <p class="text-gray-500 text-sm uppercase tracking-wider">Total Crear y Crecer</p>
                <p class="text-5xl font-bold text-cyan-800 mt-2">{{ $totalEmprender ?? 0 }}</p>
                <div class="mt-4 h-1 w-20 bg-cyan-200 mx-auto rounded-full"></div>
            </div>
        </div>
    </div>

div>

{{-- Sección de Chamba  --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        {{-- Tarjeta de Gráfico de Columnas --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <span class="w-2 h-6 bg-orange-600 rounded-full mr-3"></span>
                Cantidad de Solicitudes Registradas por el Programa Prácticas Profesionales
            </h2>
            <div id="chartColumnChamba" class="w-full h-80"></div>
        </div>
        
        {{-- Tarjeta de Total --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 flex items-center justify-center">
            <div class="text-center">
                <p class="text-gray-500 text-sm uppercase tracking-wider">Total Prácticas Profesionales</p>
                <p class="text-5xl font-bold text-orange-800 mt-2">{{ $totalChamba ?? 0 }}</p>
                <div class="mt-4 h-1 w-20 bg-orange-200 mx-auto rounded-full"></div>
            </div>
        </div>
    </div>

{{-- Sección de Oficios Emergentes --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        {{-- Tarjeta de Gráfico de Columnas --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <span class="w-2 h-6 bg-pink-600 rounded-full mr-3"></span>
                Cantidad de Proyectos Registrados por el Programa Ocupaciones Emergentes 
            </h2>
            <div id="chartColumnOficios" class="w-full h-80"></div>
        </div>
        
        {{-- Tarjeta de Total --}}
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 flex items-center justify-center">
            <div class="text-center">
                <p class="text-gray-500 text-sm uppercase tracking-wider">Total Ocupaciones Emergentes</p>
                <p class="text-5xl font-bold text-pink-800 mt-2">{{ $totalOficios ?? 0 }}</p>
                <div class="mt-4 h-1 w-20 bg-pink-200 mx-auto rounded-full"></div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Verificar que ApexCharts esté disponible
        if (typeof ApexCharts === 'undefined') {
            console.error('ApexCharts no está cargado');
            return;
        }

        // ========== GRÁFICO DE DONA ==========
        var seriesData = JSON.parse('@json($conteoProgramas->pluck("total"))');
        var labelsData = JSON.parse('@json($conteoProgramas->pluck("programa"))');

        if (seriesData && seriesData.length > 0) {
            var donutOptions = {
                series: seriesData,
                chart: {
                    type: 'donut',
                    height: 350,
                    toolbar: {
                        show: true
                    }
                },
                labels: labelsData,
                colors: ['#1e3a8a', '#b91c1c', '#15803d', '#b45309', '#6d28d9'],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '65%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total',
                                    color: '#374151',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    }
                                }
                            }
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '12px',
                        fontWeight: 'bold',
                    },
                    dropShadow: {
                        enabled: false
                    }
                },
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'center',
                    fontSize: '14px',
                    fontWeight: 500,
                    markers: {
                        width: 12,
                        height: 12,
                        radius: 12,
                    },
                    itemMargin: {
                        horizontal: 10,
                        vertical: 5
                    }
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 300
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }],
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + " participantes";
                        }
                    }
                }
            };

            var donutChart = new ApexCharts(document.querySelector("#chartDonut"), donutOptions);
            donutChart.render();
        }

        // ========== FUNCIÓN PARA CREAR GRÁFICOS DE COLUMNAS ==========
        function crearGraficoColumnas(id, datos, titulo, color) {
            var options = {
                series: [{
                    name: 'Proyectos',
                    data: [datos.activo, datos.pendiente, datos.inactivo]
                }],
                chart: {
                    type: 'bar',
                    height: 320,
                    toolbar: {
                        show: true
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        columnWidth: '50%',
                        distributed: false,
                        dataLabels: {
                            position: 'top'
                        }
                    }
                },
                colors: ['#10b981', '#f59e0b', '#ef4444'],
                dataLabels: {
                    enabled: true,
                    offsetY: -20,
                    style: {
                        fontSize: '14px',
                        fontWeight: 'bold',
                        colors: ['#333']
                    }
                },
                xaxis: {
                    categories: ['Completado', 'En Proceso', 'Por Revisar'],
                    labels: {
                        style: {
                            fontSize: '13px',
                            fontWeight: 500
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Cantidad de Proyectos',
                        style: {
                            fontSize: '12px',
                            fontWeight: 500
                        }
                    },
                    min: 0,
                    forceNiceScale: true,
                    tickAmount: 5
                },
                grid: {
                    borderColor: '#e5e7eb',
                    strokeDashArray: 4,
                    xaxis: {
                        lines: {
                            show: false
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " proyectos";
                        }
                    }
                },
                legend: {
                    show: false
                },
                title: {
                    text: titulo,
                    align: 'center',
                    style: {
                        fontSize: '14px',
                        fontWeight: 500,
                        color: '#6b7280'
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector(id), options);
            chart.render();
        }

        // ========== CREAR GRÁFICOS DE COLUMNAS PARA CADA PROGRAMA ==========
        var estadosConuco = JSON.parse('@json($estadosConuco)');
        var estadosEmprender = JSON.parse('@json($estadosEmprender)');
        var estadosCertificate = JSON.parse('@json($estadosCertificate)');
        var estadosChamba = JSON.parse('@json($estadosChamba)');
        var estadosOficios = JSON.parse('@json($estadosOficios)');

        crearGraficoColumnas("#chartColumnConuco", estadosConuco, "Distribución por Estado - Conuco Joven", "#10b981");
        crearGraficoColumnas("#chartColumnEmprender", estadosEmprender, "Distribución por Estado - Emprender Juntos", "#0891b2");
        crearGraficoColumnas("#chartColumnCertificate", estadosCertificate, "Distribución por Estado - Certificate Joven", "#4f46e5");
        crearGraficoColumnas("#chartColumnChamba", estadosChamba, "Distribución por Estado - Mi Primera Chamba", "#ea580c");
        crearGraficoColumnas("#chartColumnOficios", estadosOficios, "Distribución por Estado - Oficios Emergentes", "#db2777");
    });
</script>
@endpush

@endsection