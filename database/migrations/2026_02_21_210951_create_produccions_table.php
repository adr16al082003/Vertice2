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
        // Si la tabla existe, la eliminamos primero
        Schema::dropIfExists('produccions');
        
        Schema::create('produccions', function (Blueprint $table) {
            $table->id();
            $table->string('state_id')->unique(); // ID del path del SVG (VE-Z, VE-B, etc.)
            $table->json('produccion')->nullable(); // CAMBIADO DE string A json PARA GUARDAR ARRAY
            $table->text('descripcion')->nullable(); // CAMBIADO DE string A text
            $table->text('tarea')->nullable(); // CAMBIADO DE string A text
            $table->timestamps();
            
            // Índice para búsquedas más rápidas
            $table->index('state_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produccions');
    }
};