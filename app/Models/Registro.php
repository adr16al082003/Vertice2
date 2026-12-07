<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registro extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'nombre', 'cedula', 'telefono', 'correo', 'edad',
        'estado', 'municipio', 'parroquia', 'comuna', 'fecha',
        'programa', 'sintesis_curricular', 'datos_especificos',  'estatus', 'genero', 'nacionalidad',
    ];
    
    protected $casts = [
        'datos_especificos' => 'array',
        'fecha' => 'date'
    ];

    /**
     * Obtener la URL pública del archivo de síntesis curricular
     */
    public function getSintesisCurricularUrlAttribute()
    {
        if ($this->sintesis_curricular) {
            return asset('storage/' . $this->sintesis_curricular);
        }
        return null;
    }
}