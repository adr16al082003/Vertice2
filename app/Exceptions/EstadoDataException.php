<?php

namespace App\Exceptions;

use Exception;

class EstadoDataException extends Exception
{
    protected $code = 400;
    
    public static function estadoNotFound($estadoId)
    {
        return new static("Estado con ID {$estadoId} no encontrado", 404);
    }
    
    public static function invalidData($message)
    {
        return new static($message, 422);
    }
    
    public static function databaseError($message)
    {
        return new static("Error en base de datos: {$message}", 500);
    }
}