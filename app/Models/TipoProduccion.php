<?php

namespace App\Models;

use App\Models\Produccion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoProduccion extends Model
{
    use HasFactory;

    protected $table = 'tipo_produccion';

    protected $fillable = [
        'nombre_ocupaciones',
        'rubro_relacionado'
    ]; 

        //relacion de la produccion con el tipo de produccion
        public function produccion(){
            return $this->hasMany(Produccion::class, 'produccion', 'nombre_ocupacion');
        }

}
