<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $proyecto->titulo_proyecto }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #1f2937; margin: 40px; }
        h1 { color: #4338ca; text-align: center; }
        h2 { color: #4338ca; border-bottom: 1px solid #c7d2fe; padding-bottom: 4px; margin-top: 28px; }
        p { line-height: 1.6; white-space: pre-line; }
        .meta { text-align: center; color: #4b5563; margin-bottom: 24px; }
        .galeria { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .galeria img { width: 100%; height: 160px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb; }
        @media print {
            body { margin: 0; }
            .galeria { grid-template-columns: repeat(3, 1fr); }
        }
    </style>
</head>
<body>
    <h1>{{ $proyecto->titulo_proyecto }}</h1>
    <div class="meta">
        <p>Autor / Equipo: {{ $proyecto->autor_equipo }}</p>
        @if ($proyecto->institucion)
            <p>Institución: {{ $proyecto->institucion }}</p>
        @endif
        <p>Fecha: {{ $proyecto->fecha_presentacion->format('d/m/Y') }}</p>
    </div>

    @php
        $secciones = [
            '2. Resumen Ejecutivo' => $proyecto->resumen_ejecutivo,
            '3. Planteamiento del Problema' => $proyecto->problema,
            '3. Justificación' => $proyecto->justificacion,
            '4. Objetivo General' => $proyecto->objetivo_general,
            '4. Objetivos Específicos' => $proyecto->objetivos_especificos,
            '5. Análisis de la Demanda y Oferta' => $proyecto->analisis_demanda_oferta,
            '5. Propuesta de Valor' => $proyecto->propuesta_valor,
            '5. Estrategia de Comercialización' => $proyecto->estrategia_comercializacion,
            '6. Localización y Tamaño' => $proyecto->localizacion_tamano,
            '6. Proceso Productivo' => $proyecto->proceso_productivo,
            '6. Requerimientos Operativos' => $proyecto->requerimientos_operativos,
            '7. Estructura Administrativa' => $proyecto->estructura_administrativa,
            '7. Marco Legal' => $proyecto->marco_legal,
            '8. Inversión Inicial' => $proyecto->inversion_inicial,
            '8. Costos de Operación' => $proyecto->costos_operacion,
            '8. Proyección de Ingresos' => $proyecto->proyeccion_ingresos,
            '8. Evaluación Financiera' => $proyecto->evaluacion_financiera,
            '9. Conclusiones y Recomendaciones' => $proyecto->conclusiones_recomendaciones,
        ];
    @endphp

    @foreach ($secciones as $titulo => $contenido)
        <h2>{{ $titulo }}</h2>
        <p>{{ $contenido }}</p>
    @endforeach

    @if (!empty($proyecto->anexos))
        <h2>10. Anexos (Fotos)</h2>
        <div class="galeria">
            @foreach ($proyecto->anexos as $foto)
                <img src="{{ asset('storage/' . $foto) }}" alt="Anexo">
            @endforeach
        </div>
    @endif
</body>
</html>