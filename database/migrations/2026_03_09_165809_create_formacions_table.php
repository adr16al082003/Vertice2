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
        Schema::create('formacions', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('cedula');
            $table->string('telefono')->nullable();
            $table->unsignedBigInteger('curso_id'); // Cambiado de 'curso' a 'curso_id'
            $table->foreign('curso_id')->references('id')->on('cursos')->onDelete('cascade');
            $table->string('estado');
            $table->string('municipio');
            $table->string('parroquia');
            $table->string('comuna')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formacions');
    }
};
