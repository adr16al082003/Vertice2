<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estructuras_costos', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_producto');
            $table->string('nombre_emprendimiento')->nullable();
            $table->enum('tipo_emprendimiento', ['productor', 'vendedor', 'servicios'])->default('productor');
            $table->text('descripcion_producto')->nullable();

            $table->integer('cantidad_vender')->default(100);
            $table->enum('periodo_venta', ['dia', 'semana', 'mes'])->default('mes');
            $table->integer('unidades_estimadas_mes')->default(100);

            $table->decimal('gasto_materia_prima', 12, 2)->default(0);
            $table->decimal('gasto_empaque_presentacion', 12, 2)->default(0);
            $table->decimal('gasto_delivery_transporte', 12, 2)->default(0);
            $table->decimal('costo_producto_unidad', 12, 2)->default(0);
            $table->decimal('otros_costos_variables', 12, 2)->default(0);

            $table->decimal('gasto_personal', 12, 2)->default(0);
            $table->decimal('gasto_alquiler_espacio', 12, 2)->default(0);
            $table->decimal('gasto_servicios_basicos', 12, 2)->default(0);
            $table->decimal('gasto_herramientas_digitales', 12, 2)->default(0);
            $table->decimal('gasto_equipamiento_mantenimiento', 12, 2)->default(0);

            $table->decimal('publicidad_marketing', 12, 2)->default(0);
            $table->decimal('gastos_administrativos_legales', 12, 2)->default(0);

            $table->decimal('porcentaje_mermas', 5, 2)->default(3);
            $table->decimal('fondo_imprevistos', 12, 2)->default(0);

            $table->decimal('margen_ganancia_deseado', 5, 2)->default(30);

            $table->decimal('costo_variable_unitario', 12, 2)->default(0);
            $table->decimal('costo_fijo_mensual', 12, 2)->default(0);
            $table->decimal('costo_fijo_unitario', 12, 2)->default(0);
            $table->decimal('costo_total_unitario', 12, 2)->default(0);
            $table->decimal('precio_venta', 12, 2)->default(0);
            $table->decimal('ganancia_unitaria', 12, 2)->default(0);
            $table->decimal('ganancia_mensual', 12, 2)->default(0);
            $table->decimal('punto_equilibrio_unidades', 12, 2)->default(0);
            $table->decimal('margen_bruto_pct', 5, 2)->default(0);

            $table->string('planilla_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estructuras_costos');
    }
};