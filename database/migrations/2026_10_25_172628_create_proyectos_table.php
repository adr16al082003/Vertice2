<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();

            // 1. Portada
            $table->string('titulo_proyecto');
            $table->string('autor_equipo');
            $table->string('institucion')->nullable();
            $table->date('fecha_presentacion');

            // 2. Resumen Ejecutivo
            $table->text('resumen_ejecutivo');

            // 3. Planteamiento del Problema y Justificación
            $table->text('problema');
            $table->text('justificacion');

            // 4. Objetivos
            $table->text('objetivo_general');
            $table->text('objetivos_especificos');

            // 5. Estudio de Mercado
            $table->text('analisis_demanda_oferta');
            $table->text('propuesta_valor');
            $table->text('estrategia_comercializacion');

            // 6. Estudio Técnico y Operativo
            $table->text('localizacion_tamano');
            $table->text('proceso_productivo');
            $table->text('requerimientos_operativos');

            // 7. Estudio Organizacional y Legal
            $table->text('estructura_administrativa');
            $table->text('marco_legal');

            // 8. Estudio Financiero
            $table->text('inversion_inicial');
            $table->text('costos_operacion');
            $table->text('proyeccion_ingresos');
            $table->text('evaluacion_financiera');

            // 9. Conclusiones y Recomendaciones
            $table->text('conclusiones_recomendaciones');

            // 10. Anexos (fotos) -> JSON con rutas
            $table->json('anexos')->nullable();

            // Ruta del archivo generado en storage
            $table->string('archivo_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};