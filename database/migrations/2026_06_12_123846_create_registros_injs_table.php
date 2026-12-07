<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registros_injs', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('nacionalidad');
            $table->string('cedula');
            $table->string('telefono')->nullable();
            $table->string('correo');
            $table->date('fecha');
            $table->string('edad');
            $table->string('estado');
            $table->string('municipio');
            $table->string('parroquia');
            $table->string('comuna');
            $table->string('tipo');
            $table->string('descripcion');
            $table->string('documentacion')->nullable();
            $table->string('img1');
            $table->string('img2');
            $table->string('estatus');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros_injs');
    }
};
