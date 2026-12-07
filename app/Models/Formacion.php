<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Curso;


class Formacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'cedula',
        'telefono',
        'curso_id',
        'estado',
        'municipio',
        'parroquia',
        'comuna'
    ];

    // Relación: Una formación pertenece a un curso
    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
}