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
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: Prensa 45
            $table->string('categoria'); // Ej: Fuerza, Cardio
            $table->string('marca')->nullable(); // Ej: LifeFitness
            $table->enum('estado', ['operativo', 'mantenimiento', 'reparacion'])->default('operativo');
            $table->text('notas_estado')->nullable(); // Ej: "Rueda trabada"
            $table->date('fecha_adquisicion')->nullable();
            $table->date('ultimo_mantenimiento')->nullable();
            $table->string('imagen_url')->nullable(); // Opcional, para foto
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
