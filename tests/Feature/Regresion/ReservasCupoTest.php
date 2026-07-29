<?php

use App\Livewire\ModEstudiante\Reservas\MisReservas;
use App\Models\Actividad;
use App\Models\Estudiante;
use App\Models\HorarioActividad;
use App\Models\Reserva;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    // FECHA_BASE_PRUEBAS cae en lunes, que es dia_semana = 1.
    $this->fecha = Carbon::parse(FECHA_BASE_PRUEBAS)->toDateString();

    $this->actividad = Actividad::factory()->conCupo(2)->create([
        'entrenador_id' => crearEntrenador()->id,
    ]);

    $this->horario = HorarioActividad::factory()->create([
        'actividad_id' => $this->actividad->id,
        'dia_semana' => 1,
    ]);

    $this->estudiante = crearEstudianteConCuenta();
    $this->actingAs($this->estudiante->user);
});

test('un estudiante puede reservar una clase con cupo disponible', function () {
    Livewire::test(MisReservas::class)
        ->call('reservar', $this->horario->id, $this->fecha)
        ->assertDispatched('swal');

    expect(Reserva::where('estudiante_id', $this->estudiante->id)->count())->toBe(1);
});

test('no se puede reservar dos veces la misma clase en la misma fecha', function () {
    Reserva::factory()->create([
        'estudiante_id' => $this->estudiante->id,
        'horario_actividad_id' => $this->horario->id,
        'fecha_reserva' => $this->fecha,
    ]);

    Livewire::test(MisReservas::class)
        ->call('reservar', $this->horario->id, $this->fecha)
        ->assertDispatched('swal');

    // Sigue habiendo una sola: la duplicada no se creó.
    expect(Reserva::where('estudiante_id', $this->estudiante->id)->count())->toBe(1);
});

test('no se puede reservar una clase que alcanzó su cupo máximo', function () {
    // La actividad admite 2; se llenan con otros estudiantes.
    Reserva::factory()->count(2)->sequence(
        ['estudiante_id' => Estudiante::factory()->create()->id],
        ['estudiante_id' => Estudiante::factory()->create()->id],
    )->create([
        'horario_actividad_id' => $this->horario->id,
        'fecha_reserva' => $this->fecha,
    ]);

    Livewire::test(MisReservas::class)
        ->call('reservar', $this->horario->id, $this->fecha)
        ->assertDispatched('swal');

    expect(Reserva::where('horario_actividad_id', $this->horario->id)->count())->toBe(2);
    expect(Reserva::where('estudiante_id', $this->estudiante->id)->exists())->toBeFalse();
});

test('la misma clase puede reservarse en otra fecha', function () {
    Reserva::factory()->create([
        'estudiante_id' => $this->estudiante->id,
        'horario_actividad_id' => $this->horario->id,
        'fecha_reserva' => $this->fecha,
    ]);

    $otraFecha = Carbon::parse(FECHA_BASE_PRUEBAS)->addWeek()->toDateString();

    Livewire::test(MisReservas::class)
        ->call('reservar', $this->horario->id, $otraFecha);

    expect(Reserva::where('estudiante_id', $this->estudiante->id)->count())->toBe(2);
});

test('un estudiante puede cancelar su propia reserva', function () {
    $reserva = Reserva::factory()->create([
        'estudiante_id' => $this->estudiante->id,
        'horario_actividad_id' => $this->horario->id,
        'fecha_reserva' => $this->fecha,
    ]);

    Livewire::test(MisReservas::class)
        ->call('cancelar', $reserva->id);

    expect(Reserva::find($reserva->id))->toBeNull();
});

test('un estudiante no puede cancelar la reserva de otro', function () {
    $otroEstudiante = Estudiante::factory()->create();

    $reservaAjena = Reserva::factory()->create([
        'estudiante_id' => $otroEstudiante->id,
        'horario_actividad_id' => $this->horario->id,
        'fecha_reserva' => $this->fecha,
    ]);

    Livewire::test(MisReservas::class)
        ->call('cancelar', $reservaAjena->id);

    // La reserva ajena debe seguir existiendo.
    expect(Reserva::find($reservaAjena->id))->not->toBeNull();
});