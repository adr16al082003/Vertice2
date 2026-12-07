<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'titulo_proyecto',
        'autor_equipo',
        'institucion',
        'fecha_presentacion',
        'resumen_ejecutivo',
        'problema',
        'justificacion',
        'objetivo_general',
        'objetivos_especificos',
        'analisis_demanda_oferta',
        'propuesta_valor',
        'estrategia_comercializacion',
        'localizacion_tamano',
        'proceso_productivo',
        'requerimientos_operativos',
        'estructura_administrativa',
        'marco_legal',
        'inversion_inicial',
        'costos_operacion',
        'proyeccion_ingresos',
        'evaluacion_financiera',
        'conclusiones_recomendaciones',
        'anexos',
        'archivo_path',
    ];

    protected $casts = [
        'fecha_presentacion' => 'date',
        'anexos' => 'array', // Se maneja como array de rutas
    ];
}