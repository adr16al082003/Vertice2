<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    use HasFactory;

    protected $table = 'curriculums';
    protected $fillable = [
        'foto',
        'nombre_completo',
        'edad',
        'cedula',
        'ubicacion',
        'telefono',
        'correo',
        'redes',
        'perfil_profesional',
        'experiencia_laboral',
        'educacion',
        'cursos',
        'habilidades',
    ];

    protected $casts = [
        'experiencia_laboral' => 'array',
        'educacion'           => 'array',
        'cursos'              => 'array',
        'habilidades'         => 'array',
    ];
}