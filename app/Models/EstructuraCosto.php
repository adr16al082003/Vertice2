<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class EstructuraCosto extends Model
{
    use HasFactory;

    protected $table = 'estructuras_costos';

    protected $fillable = [
        'nombre_producto', 'nombre_emprendimiento', 'tipo_emprendimiento',
        'descripcion_producto', 'cantidad_vender', 'periodo_venta',
        'unidades_estimadas_mes',

        'gasto_materia_prima', 'gasto_empaque_presentacion',
        'gasto_delivery_transporte', 'costo_producto_unidad',
        'otros_costos_variables',

        'gasto_personal', 'gasto_alquiler_espacio', 'gasto_servicios_basicos',
        'gasto_herramientas_digitales', 'gasto_equipamiento_mantenimiento',

        'publicidad_marketing', 'gastos_administrativos_legales',

        'porcentaje_mermas', 'fondo_imprevistos',

        'margen_ganancia_deseado',

        'costo_variable_unitario', 'costo_fijo_mensual', 'costo_fijo_unitario',
        'costo_total_unitario', 'precio_venta', 'ganancia_unitaria',
        'ganancia_mensual', 'punto_equilibrio_unidades', 'margen_bruto_pct',

        'planilla_path',
    ];

    protected $appends = ['ruta_planilla', 'url_planilla'];

    protected $casts = [
        'gasto_materia_prima' => 'decimal:2',
        'gasto_empaque_presentacion' => 'decimal:2',
        'gasto_delivery_transporte' => 'decimal:2',
        'costo_producto_unidad' => 'decimal:2',
        'otros_costos_variables' => 'decimal:2',
        'gasto_personal' => 'decimal:2',
        'gasto_alquiler_espacio' => 'decimal:2',
        'gasto_servicios_basicos' => 'decimal:2',
        'gasto_herramientas_digitales' => 'decimal:2',
        'gasto_equipamiento_mantenimiento' => 'decimal:2',
        'publicidad_marketing' => 'decimal:2',
        'gastos_administrativos_legales' => 'decimal:2',
        'porcentaje_mermas' => 'decimal:2',
        'fondo_imprevistos' => 'decimal:2',
        'margen_ganancia_deseado' => 'decimal:2',
        'costo_variable_unitario' => 'decimal:2',
        'costo_fijo_mensual' => 'decimal:2',
        'costo_fijo_unitario' => 'decimal:2',
        'costo_total_unitario' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'ganancia_unitaria' => 'decimal:2',
        'ganancia_mensual' => 'decimal:2',
        'punto_equilibrio_unidades' => 'decimal:2',
        'margen_bruto_pct' => 'decimal:2',
    ];

    public function getRutaPlanillaAttribute(): string
    {
        return $this->planilla_path ?: "planillas/planilla-costos-{$this->id}.html";
    }

    public function getUrlPlanillaAttribute(): string
    {
        return asset('storage/' . $this->ruta_planilla);
    }

    public function planillaExiste(): bool
    {
        return Storage::disk('public')->exists($this->ruta_planilla);
    }
}