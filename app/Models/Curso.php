<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Formacion;

class Curso extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre'
    ];

    // Relación: Un curso puede tener muchas formaciones
    public function formacions()
    {
        return $this->hasMany(Formacion::class);
    }
}
