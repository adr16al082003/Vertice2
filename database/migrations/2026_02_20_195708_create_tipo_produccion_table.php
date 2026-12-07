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
        Schema::create('tipo_produccion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_ocupacion')->unique();
            $table->string('rubro_relacionado')->nullable(); // Detalles adicionales sobre el tipo de producción
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_produccion');
    }
};
