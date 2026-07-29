<?php

namespace Tests\Feature\Snapshots;

use Tests\TestCase;
use Spatie\Snapshots\MatchesSnapshots;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Livewire\Inscripciones\ListaInscripciones;
use App\Livewire\Asistencias\AsistenciasRegistro;
use App\Models\Semestre;
use App\Models\SemestreElegido;
use App\Models\Escuela;
use App\Models\Role;

class ComponentesSnapshotTest extends TestCase
{
    use RefreshDatabase;
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['id' => 1], ['nombre' => 'Administrador', 'descripcion' => 'Admin']);
        Role::firstOrCreate(['id' => 2], ['nombre' => 'Entrenador', 'descripcion' => 'Entrenador']);
        Role::firstOrCreate(['id' => 3], ['nombre' => 'Estudiante', 'descripcion' => 'Estudiante']);
    }

    private function cleanLivewireHtml(string $html): string
    {
        // Normaliza IDs, checksums y endpoints estocásticos generados dinámicamente por Livewire
        $html = preg_replace('/wire:id="[^"]+"/', 'wire:id="STATIC_ID"', $html);
        $html = preg_replace('/livewire-unit-test-endpoint(\\\\|\/)+[a-zA-Z0-9]+/', 'livewire-unit-test-endpoint/STATIC_ENDPOINT', $html);
        $html = preg_replace('/window\.Livewire\.find\(\'[^\']+\'\)/', "window.Livewire.find('STATIC_ID')", $html);
        $html = preg_replace('/&quot;id&quot;:&quot;[a-zA-Z0-9]+&quot;/', '&quot;id&quot;:&quot;STATIC_ID&quot;', $html);
        $html = preg_replace('/&quot;checksum&quot;:&quot;[a-zA-Z0-9]+&quot;/', '&quot;checksum&quot;:&quot;STATIC_CHECKSUM&quot;', $html);
        // Normaliza los IDs autoincrementales de la base de datos: MySQL no
        // reinicia el AUTO_INCREMENT al revertir las transacciones de
        // RefreshDatabase, así que su valor depende de cuántas pruebas se
        // ejecutaron antes y haría inestable el snapshot.
        $html = preg_replace('/&quot;semestreSeleccionadoId&quot;:\d+/', '&quot;semestreSeleccionadoId&quot;:ID', $html);
        $html = preg_replace('/&quot;keys&quot;:\[\d+(,\d+)*\]/', '&quot;keys&quot;:[ID]', $html);
        $html = preg_replace('/<option value="\d+">/', '<option value="ID">', $html);

        return $html;
        return $html;
    }

    public function test_snapshot_componente_lista_inscripciones(): void
    {
        Semestre::create(['semestre' => '2026-I']);
        SemestreElegido::create(['semestre_elegido' => '2026-I']);
        Escuela::create(['escuela' => 'Ingeniería de Sistemas']);

        $component = Livewire::test(ListaInscripciones::class);

        $this->assertMatchesSnapshot($this->cleanLivewireHtml($component->html()));
    }

    public function test_snapshot_componente_asistencias_registro(): void
    {
        $component = Livewire::test(AsistenciasRegistro::class);

        $this->assertMatchesSnapshot($this->cleanLivewireHtml($component->html()));
    }
}
