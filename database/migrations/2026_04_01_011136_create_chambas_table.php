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
        Schema::create('chambas', function (Blueprint $table) {
            $table->id();
            $table->string('state_id')->unique(); // ID del path del SVG (VE-Z, VE-B, etc.)
            $table->string('cantidad')->nullable();
            $table->string('cantidad_A')->nullable();
            $table->json('area_chamba')->nullable(); // CAMBIADO DE string A json PARA GUARDAR ARRAY
            $table->text('descripcion')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chambas');
    }
};
