<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chamba extends Model
{
    protected $table = 'chambas';

    protected $fillable = [
        'state_id',
        'cantidad',
        'cantidad_A',
        'area_chamba',
        'descripcion'
    ];

    protected $casts = [
        'area_chamba' => 'string'
    ];
}
