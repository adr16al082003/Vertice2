<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrosInj extends Model
{
    use HasFactory;

    protected $table = 'registros_injs';

    protected $fillable = [
        'nombre',
        'nacionalidad',
        'cedula',
        'telefono',
        'correo',
        'fecha',
        'edad',
        'estado',
        'municipio',
        'parroquia',
        'comuna',
        'tipo',
        'descripcion',
        'documentacion',
        'img1',
        'img2',
        'estatus'
    ];

    protected $casts = [
        'fecha' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    
protected $attributes = [
    'estatus' => 'pendiente' // Valor por defecto
];

    // Accessors
    public function getEstatusBadgeAttribute()
    {
        $badges = [
            'pendiente' => 'warning',
            'aprobado' => 'success',
            'rechazado' => 'danger',
            'procesando' => 'info'
        ];
        
        $color = $badges[$this->estatus] ?? 'secondary';
        return "<span class='badge badge-{$color}'>{$this->estatus}</span>";
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estatus', 'pendiente');
    }

    public function scopeAprobados($query)
    {
        return $query->where('estatus', 'aprobado');
    }
}