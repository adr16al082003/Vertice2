<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    use HasFactory;

    protected $table = 'tareas';

    protected $fillable = [
        'state_id',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    // Accesor para convertir status de BD a formato frontend
    public function getStatusFrontendAttribute()
    {
        return $this->status === 'no_cumplio' ? 'no-cumplio' : $this->status;
    }
}