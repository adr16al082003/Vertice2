<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('genero');
            $table->string('nacionalidad');
            $table->string('cedula');
            $table->string('telefono')->nullable();
            $table->string('correo');
            $table->string('edad');
            $table->string('estado');
            $table->string('municipio');
            $table->string('parroquia');
            $table->string('comuna');
            $table->date('fecha');
            $table->string('estatus');
            $table->string('programa');
            
            $table->string('sintesis_curricular')->nullable();
            
            // Campos dinámicos según el programa
            $table->json('datos_especificos')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};