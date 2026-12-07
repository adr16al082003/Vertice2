<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oficio extends Model
{

    protected $table = 'oficios';
    protected $fillable = [
        'state_id',
        'cantidad',
        'oficio',
        'descripcion',
    ];

    protected $casts = [
        'oficio' => 'string'
    ];
}
