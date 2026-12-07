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
        Schema::create('curriculums', function (Blueprint $table) {
            $table->id();
            $table->string('foto')->nullable();
            $table->string('nombre_completo');
            $table->integer('edad');
            $table->string('cedula');
            $table->string('ubicacion');
            $table->string('telefono');
            $table->string('correo');
            $table->string('redes')->nullable();
            $table->text('perfil_profesional');
            $table->json('experiencia_laboral')->nullable();
            $table->json('educacion')->nullable();
            $table->json('cursos')->nullable();
            $table->json('habilidades')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculums');
    }
};
