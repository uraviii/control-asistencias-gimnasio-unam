<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TABLAS PARA ACTIVIDADES (CLASES GRUPALES)
        
        // La "Clase" en abstracto (Ej: "Spinning Mañana", "Yoga Avanzado")
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: "Zumba"
            $table->text('descripcion')->nullable();
            $table->foreignId('entrenador_id')->constrained('users')->cascadeOnDelete();
            $table->integer('cupo_maximo')->default(20);
            $table->string('lugar')->nullable(); // Ej: "Sala 1", "Piscina"
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Los horarios específicos (Ej: Los Lunes a las 10am)
        Schema::create('horarios_actividad', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actividad_id')->constrained('actividades')->cascadeOnDelete();
            $table->tinyInteger('dia_semana'); // 1=Lunes, 7=Domingo
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->timestamps();
        });

        // Las reservas de los estudiantes
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->cascadeOnDelete();
            $table->foreignId('horario_actividad_id')->constrained('horarios_actividad')->cascadeOnDelete();
            $table->date('fecha_reserva'); // Para qué fecha específica es la reserva
            $table->string('estado')->default('reservado'); // reservado, asistio, cancelado
            $table->timestamps();
        });


        // 2. TABLAS PARA RUTINAS (GYM)

        // Catálogo de ejercicios (Biblioteca)
        Schema::create('ejercicios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: "Press de Banca"
            $table->string('grupo_muscular'); // Ej: "Pecho"
            $table->string('video_url')->nullable(); // Link a YouTube opcional
            $table->timestamps();
        });

        // La Rutina (Cabecera)
        Schema::create('rutinas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: "Hipertrofia Semanal"
            $table->text('descripcion')->nullable();
            $table->foreignId('creado_por')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        // Detalle de la rutina (Qué ejercicios tiene)
        Schema::create('rutina_ejercicio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rutina_id')->constrained('rutinas')->cascadeOnDelete();
            $table->foreignId('ejercicio_id')->constrained('ejercicios')->cascadeOnDelete();
            $table->unsignedTinyInteger('dia_semana')->default(1);
            $table->string('series')->nullable(); // Ej: "4"
            $table->string('repeticiones')->nullable(); // Ej: "10-12"
            $table->string('descanso')->nullable(); // Ej: "90 seg"
            $table->timestamps();
        });

        // Asignación (Qué estudiante tiene qué rutina)
        Schema::create('asignacion_rutinas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->cascadeOnDelete();
            $table->foreignId('rutina_id')->constrained('rutinas')->cascadeOnDelete();
            $table->foreignId('asignado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignacion_rutinas');
        Schema::dropIfExists('rutina_ejercicio');
        Schema::dropIfExists('rutinas');
        Schema::dropIfExists('ejercicios');
        Schema::dropIfExists('reservas');
        Schema::dropIfExists('horarios_actividad');
        Schema::dropIfExists('actividades');
    }
};