<?php

// app/Models/EstadoMapa.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoMapa extends Model
{
    use HasFactory;

    protected $fillable = [
        'estado_id',
        'status'
    ];

    protected $casts = [
        'status' => 'string'
    ];
}