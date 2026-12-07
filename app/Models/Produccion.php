<?php

namespace App\Models;
use App\Models\TipoProduccion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produccion extends Model
{
    use HasFactory;

    protected $table = 'produccions';

    protected $fillable = [
        'state_id',
        'produccion',
        'descripcion',
        'tarea'
    ];

    protected $casts = [
        'produccion' => 'string'
    ];

    //relacion de la produccion con el tipo de produccion
    public function tipoProduccion(){
        return $this->belongsTo(TipoProduccion::class, 'produccion', 'nombre_ocupacion');
    }
}