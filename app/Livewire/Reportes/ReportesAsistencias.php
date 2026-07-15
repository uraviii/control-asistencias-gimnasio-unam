<?php

namespace App\Livewire\Reportes;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Estudiante;
use App\Models\MovimientoAsistencia;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Semestre;
use App\Models\Escuela;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportesAsistencias extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $fechaFiltro = '';
    public $perEstudiante = '';
    public $perSemestre = '';
    public $perEscuela = '';
    public $rangoFechas = ['inicio' => '', 'fin' => ''];
    public $tipoMovimiento = '';
    public $isLoading = false;

    public function resetFilters()
    {
        $this->reset([
            'search', 'fechaFiltro', 'perEstudiante', 'perSemestre', 
            'perEscuela', 'rangoFechas','tipoMovimiento'
        ]);
        $this->resetPage();
    }

    public function downloadPdf()
    {
        $this->isLoading = true;
        
        $movimientos = $this->getFilteredMovimientos(false);

        // Obtener los meses y años de los movimientos
        $meses = [];
        $años = [];

        $estudiante = $this->perEstudiante ? Estudiante::find($this->perEstudiante) : null;
        $semestre = $this->perSemestre ? Semestre::find($this->perSemestre) : null;
        $escuela = $this->perEscuela ? Escuela::find($this->perEscuela) : null;

        foreach ($movimientos as $movimiento) {
            if ($movimiento->fecha_hora) {
                $fecha = Carbon::parse($movimiento->fecha_hora);
                $mes = $fecha->locale('es')->isoFormat('MMMM');
                $año = $fecha->year;

                if (!in_array($mes, $meses)) $meses[] = $mes;
                if (!in_array($año, $años)) $años[] = $año;
            }
        }

        $logo = base64_encode(file_get_contents(public_path('img/UNAM.png')));
        $pdfData = [
            'estudiante' => $estudiante,
            'semestre' => $semestre,
            'escuela' => $escuela,
            'movimientos' => $movimientos,
            'logo' => $logo,
            // Lógica de meses/años (esta parte estaba bien)
            'meses' => $movimientos->map(fn($mov) => Carbon::parse($mov->fecha_hora)->locale('es')->isoFormat('MMMM'))->unique()->sort()->values(),
            'años' => $movimientos->map(fn($mov) => Carbon::parse($mov->fecha_hora)->year)->unique()->sort()->values(),
        ];
        // --- FIN CORRECCIÓN PDF ---

        $pdf = Pdf::loadView('pdf.asistencias', $pdfData);

        $this->isLoading = false;

        // Nombre de archivo dinámico (opcional)
        $fileName = 'reporte_asistencias_' . now()->format('Ymd_His') . '.pdf';

        return response()->streamDownload(
            fn () => print($pdf->output()),
            $fileName,
            ['Content-Type' => 'application/pdf']
        );
    }

    private function getFilteredMovimientos($paginate = true)
    {
        $query = MovimientoAsistencia::query()
            // ¡CORREGIDO! Cargamos las relaciones necesarias
            ->with(['estudiante.escuela', 'semestre']) 
            // Búsqueda General
            ->when($this->search, function ($q) {
                $q->where(function($subq) { // Agrupamos los OR
                    // Busca en estudiante
                    $subq->whereHas('estudiante', function (Builder $estQ) {
                        $estQ->where('nombre', 'like', '%' . $this->search . '%')
                             ->orWhere('apellido', 'like', '%' . $this->search . '%')
                             ->orWhere('codigo_estudiante', 'like', '%' . $this->search . '%')
                             // Busca en el nombre de la escuela relacionada
                             ->orWhereHas('escuela', function (Builder $escQ) {
                                  $escQ->where('escuela', 'like', '%' . $this->search . '%');
                              });
                    })
                    // Busca en el nombre del semestre relacionado
                    ->orWhereHas('semestre', function (Builder $semQ) {
                         $semQ->where('semestre', 'like', '%' . $this->search . '%');
                    })
                    // Busca en tipo
                    ->orWhere('tipo', 'like', '%' . $this->search . '%');
                });
            })
            // Filtro por Estudiante (ID)
            ->when($this->perEstudiante, function ($q) {
                $q->where('estudiante_id', $this->perEstudiante);
            })
            // Filtro por Escuela (ID) - ¡CORREGIDO!
            ->when($this->perEscuela, function ($q) {
                // Filtra donde el estudiante relacionado tiene ese escuela_id
                $q->whereHas('estudiante', function (Builder $subq) {
                    $subq->where('escuela_id', $this->perEscuela);
                });
            })
            // Filtro por Semestre (ID) - ¡CORREGIDO!
            ->when($this->perSemestre, function ($q) {
                $q->where('semestre_id', $this->perSemestre);
            })
            // Filtro por Tipo de Movimiento
            ->when($this->tipoMovimiento, function ($q) {
                $q->where('tipo', $this->tipoMovimiento);
            })
            // Filtro por Fecha Específica
            ->when($this->fechaFiltro, function ($q) {
                $q->whereDate('fecha_hora', $this->fechaFiltro);
            })
            // Filtro por Rango de Fechas
            ->when($this->rangoFechas['inicio'] && $this->rangoFechas['fin'], function ($q) {
                 $q->whereBetween('fecha_hora', [
                     Carbon::parse($this->rangoFechas['inicio'])->startOfDay(), // Incluye todo el día de inicio
                     Carbon::parse($this->rangoFechas['fin'])->endOfDay() // Incluye todo el día de fin
                 ]);
            })
            ->orderBy('fecha_hora', 'desc'); // Ordenamos por fecha

        return $paginate ? $query->paginate($this->perPage) : $query->get();
    }

    public function render()
    {
        // Cargamos estudiantes (ID y nombre completo) para el dropdown
        $estudiantes = Estudiante::orderBy('apellido')->orderBy('nombre')
                        ->get(['id', 'nombre', 'apellido']);

        // Cargamos semestres (ID y nombre) para el dropdown
        $semestres = Semestre::orderBy('semestre', 'desc')->get(['id', 'semestre']);

        // Cargamos escuelas (ID y nombre) para el dropdown
        $escuelas = Escuela::orderBy('escuela')->get(['id', 'escuela']);

        return view('livewire.reportes.reportes-asistencias', [
            'movimientos' => $this->getFilteredMovimientos(),
            'estudiantes' => $estudiantes, // Pasamos la colección
            'semestres' => $semestres,     // Pasamos la colección
            'escuelas' => $escuelas,       // Pasamos la colección
        ])->layout('layouts.app');
    }
}
