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
        Schema::create('estados_data', function (Blueprint $table) {
            $table->id();
            $table->string('estado_id')->unique(); // ID del <path> del SVG
            $table->json('tareas_status')->nullable();
            $table->enum('tipo_produccion', ['ganadera', 'agricultura'])->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estados_data');
    }
};
