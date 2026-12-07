<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprender extends Model
{
    protected $fillable = [
        'state_id',
        'cantidad',
        'emprendimiento',
        'descripcion',
    ];

    protected $casts = [
        'emprendimiento' => 'string'
    ];
}
