<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $proyecto->titulo_proyecto }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700&family=Inter:wght@400;600;700&display=swap');

        .tesis-body {
            font-family: 'Merriweather', Georgia, 'Times New Roman', serif;
            font-size: 15px;
            line-height: 1.85;
            color: #1f2937;
            text-align: justify;
        }
        .tesis-heading {
            font-family: 'Inter', Arial, sans-serif;
        }
        .tesis-body p {
            text-indent: 2.5em;
            margin-bottom: 1em;
            hyphens: auto;
        }
        .tesis-body p.no-indent {
            text-indent: 0;
        }
        .tesis-portada {
            border: 2px solid #1e3a8a;
            padding: 3rem 2rem;
            background: #f8fafc;
        }
        .tesis-linea {
            border-top: 1px solid #cbd5e1;
        }
        .tesis-figura figcaption {
            font-family: 'Inter', Arial, sans-serif;
            font-size: 11px;
            color: #64748b;
            text-align: center;
            margin-top: 6px;
            font-style: italic;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .print-container {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
            .tesis-portada {
                border: none !important;
                background: white !important;
                page-break-after: always;
            }
            .tesis-seccion {
                page-break-inside: avoid;
            }
            .tesis-figura {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-slate-200 min-h-screen">
    <div class="max-w-4xl mx-auto py-10 px-4">

        {{-- Barra de acciones (oculta al imprimir) --}}
        <div class="no-print flex flex-wrap items-center justify-between gap-3 mb-6">
            <a href="{{ route('proyectos.index') }}"
               class="px-4 py-2 rounded-md border border-slate-400 text-slate-700 bg-white hover:bg-slate-50 transition text-sm tesis-heading">
                &larr; Nuevo proyecto
            </a>
            <button onclick="window.print()"
                    class="px-6 py-2.5 rounded-md bg-slate-800 text-white font-semibold hover:bg-slate-900 transition text-sm shadow tesis-heading">
                Imprimir / Guardar PDF
            </button>
        </div>

        @if (session('success'))
            <div class="no-print bg-emerald-50 border-l-4 border-emerald-600 text-emerald-800 px-5 py-3 mb-6 rounded tesis-heading text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- DOCUMENTO TIPO TESIS --}}
        <div class="print-container bg-white shadow-2xl rounded-sm p-10 md:p-16 space-y-10 tesis-body">

            {{-- PORTADA --}}
            <div class="tesis-portada text-center space-y-6">
                @if ($proyecto->institucion)
                    <p class="no-indent tesis-heading text-sm uppercase tracking-[0.25em] text-slate-600">
                        {{ $proyecto->institucion }}
                    </p>
                @endif

                <div class="tesis-linea w-24 mx-auto"></div>

                <h1 class="tesis-heading text-2xl md:text-3xl font-bold text-slate-900 leading-snug uppercase tracking-wide">
                    {{ $proyecto->titulo_proyecto }}
                </h1>

                <div class="tesis-linea w-24 mx-auto"></div>

                <div class="pt-6 space-y-1 tesis-heading text-sm text-slate-700">
                    <p class="no-indent"><span class="font-semibold">Autor / Equipo:</span> {{ $proyecto->autor_equipo }}</p>
                    @if ($proyecto->institucion)
                        <p class="no-indent"><span class="font-semibold">Institución:</span> {{ $proyecto->institucion }}</p>
                    @endif
                    <p class="no-indent"><span class="font-semibold">Fecha de presentación:</span> {{ $proyecto->fecha_presentacion->format('d/m/Y') }}</p>
                </div>
            </div>

            {{-- ÍNDICE --}}
            <section class="tesis-seccion">
                <h2 class="tesis-heading text-lg font-bold text-slate-900 uppercase tracking-widest border-b-2 border-slate-800 pb-2 mb-4">
                    Índice
                </h2>
                <ol class="tesis-heading text-sm text-slate-700 space-y-1.5 list-none">
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>1. Portada</span></li>
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>2. Resumen Ejecutivo</span></li>
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>3. Planteamiento del Problema y Justificación</span></li>
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>4. Objetivos del Proyecto</span></li>
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>5. Estudio de Mercado</span></li>
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>6. Estudio Técnico y Operativo</span></li>
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>7. Estudio Organizacional y Legal</span></li>
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>8. Estudio Financiero</span></li>
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>9. Conclusiones y Recomendaciones</span></li>
                    <li class="flex justify-between border-b border-dotted border-slate-300 pb-1"><span>10. Anexos</span></li>
                </ol>
            </section>

            @php
                $secciones = [
                    ['1', 'Resumen Ejecutivo', $proyecto->resumen_ejecutivo],
                    ['2', 'Planteamiento del Problema', $proyecto->problema],
                    ['2.1', 'Justificación', $proyecto->justificacion],
                    ['3', 'Objetivo General', $proyecto->objetivo_general],
                    ['3.1', 'Objetivos Específicos', $proyecto->objetivos_especificos],
                    ['4', 'Análisis de la Demanda y Oferta', $proyecto->analisis_demanda_oferta],
                    ['4.1', 'Propuesta de Valor', $proyecto->propuesta_valor],
                    ['4.2', 'Estrategia de Comercialización', $proyecto->estrategia_comercializacion],
                    ['5', 'Localización y Tamaño', $proyecto->localizacion_tamano],
                    ['5.1', 'Proceso Productivo', $proyecto->proceso_productivo],
                    ['5.2', 'Requerimientos Operativos', $proyecto->requerimientos_operativos],
                    ['6', 'Estructura Administrativa', $proyecto->estructura_administrativa],
                    ['6.1', 'Marco Legal', $proyecto->marco_legal],
                    ['7', 'Inversión Inicial', $proyecto->inversion_inicial],
                    ['7.1', 'Costos de Operación', $proyecto->costos_operacion],
                    ['7.2', 'Proyección de Ingresos', $proyecto->proyeccion_ingresos],
                    ['7.3', 'Evaluación Financiera', $proyecto->evaluacion_financiera],
                    ['8', 'Conclusiones y Recomendaciones', $proyecto->conclusiones_recomendaciones],
                ];
            @endphp

            @foreach ($secciones as [$num, $titulo, $contenido])
                <section class="tesis-seccion">
                    <h2 class="tesis-heading text-base font-bold text-slate-900 uppercase tracking-wider border-b border-slate-300 pb-2 mb-4">
                        <span class="text-slate-500 mr-2">{{ $num }}.</span>{{ $titulo }}
                    </h2>
                    <p class="text-slate-800">{{ $contenido }}</p>
                </section>
            @endforeach

            {{-- ANEXOS --}}
            @if (!empty($proyecto->anexos))
                <section class="tesis-seccion">
                    <h2 class="tesis-heading text-base font-bold text-slate-900 uppercase tracking-wider border-b border-slate-300 pb-2 mb-4">
                        <span class="text-slate-500 mr-2">9.</span>Anexos
                    </h2>
                    <p class="no-indent text-sm text-slate-500 italic mb-4 tesis-heading">
                        Las siguientes figuras complementan la información presentada en el documento.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach ($proyecto->anexos as $i => $foto)
                            <figure class="tesis-figura">
                                <div class="border border-slate-300 p-2 bg-white">
                                    <img src="{{ asset('storage/' . $foto) }}" alt="Anexo {{ $i + 1 }}" class="w-full h-40 object-cover">
                                </div>
                                <figcaption>Figura {{ $i + 1 }}. Anexo fotográfico del proyecto.</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- PIE DE DOCUMENTO --}}
            <footer class="tesis-heading text-center text-xs text-slate-500 border-t border-slate-300 pt-4 mt-10">
                <p class="no-indent">{{ $proyecto->titulo_proyecto }} &mdash; {{ $proyecto->fecha_presentacion->format('Y') }}</p>
                <p class="no-indent">{{ $proyecto->autor_equipo }}</p>
            </footer>
        </div>
    </div>
</body>
</html>