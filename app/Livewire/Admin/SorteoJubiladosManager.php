<?php

namespace App\Livewire\Admin;

use App\Models\Adscripcion;
use App\Models\Employee;
use App\Models\SorteoJubilado;
use App\Models\Turno;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class SorteoJubiladosManager extends Component
{
    use WithPagination;

    // Buscador dedicado por matrícula (abre pantalla/modal de detalle + tarjetón)
    public string $matriculaSearch = '';
    public ?string $matriculaFeedback = null;
    public string $matriculaFeedbackType = 'info';

    // Modal / pantalla de detalle del trabajador seleccionado
    public ?SorteoJubilado $selectedRegistro = null;
    public bool $showDetailModal = false;

    // Filtros de la tabla general
    public string $tableSearch = '';
    public string $filterAdscripcion = '';
    public string $filterTurno = '';
    public int $perPage = 15;

    public function updatedTableSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterAdscripcion(): void
    {
        $this->resetPage();
    }

    public function updatedFilterTurno(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    /**
     * Busca por matrícula exacta (también acepta folio o CURP) y despliega la ficha completa con visor de tarjetón.
     */
    public function buscarPorMatricula(): void
    {
        $term = trim($this->matriculaSearch);
        $this->matriculaFeedback = null;

        if ($term === '') {
            $this->matriculaFeedbackType = 'warning';
            $this->matriculaFeedback = 'Ingresa una matrícula para realizar la búsqueda.';
            return;
        }

        $registro = SorteoJubilado::with(['user', 'genero', 'adscripcion', 'categoria', 'turno'])
            ->where(function ($q) use ($term) {
                $q->where('matricula', $term)
                    ->orWhereHas('user', fn ($uq) => $uq->where('employee_id', $term))
                    ->orWhere('folio', strtoupper($term))
                    ->orWhere('curp', strtoupper($term));
            })
            ->first();

        if ($registro) {
            $this->selectedRegistro = $registro;
            $this->showDetailModal = true;
            return;
        }

        // Verificar si el trabajador existe en usuarios o en padrón de empleados, pero aún no se registra en el sorteo
        $usuario = User::where('employee_id', $term)->first();
        if ($usuario) {
            $this->matriculaFeedbackType = 'warning';
            $this->matriculaFeedback = "El compañero {$usuario->name} (Matrícula: {$term}) tiene cuenta en el sistema, pero aún no se ha registrado en el Sorteo de Jubilados.";
            return;
        }

        $empleado = Employee::where('matricula', $term)->first();
        if ($empleado) {
            $this->matriculaFeedbackType = 'warning';
            $this->matriculaFeedback = "El compañero {$empleado->nombre_completo} (Matrícula: {$term}) aparece en el padrón, pero aún no cuenta con registro en el Sorteo de Jubilados.";
            return;
        }

        $this->matriculaFeedbackType = 'error';
        $this->matriculaFeedback = "No se encontró ningún registro en el sorteo con la matrícula \"{$term}\".";
    }

    public function limpiarBusquedaMatricula(): void
    {
        $this->matriculaSearch = '';
        $this->matriculaFeedback = null;
    }

    public function verDetalle(int $registroId): void
    {
        $registro = SorteoJubilado::with(['user', 'genero', 'adscripcion', 'categoria', 'turno'])
            ->find($registroId);

        if ($registro) {
            $this->selectedRegistro = $registro;
            $this->showDetailModal = true;
        }
    }

    public function cerrarDetalle(): void
    {
        $this->showDetailModal = false;
        $this->selectedRegistro = null;
    }

    public function limpiarFiltrosTabla(): void
    {
        $this->reset(['tableSearch', 'filterAdscripcion', 'filterTurno']);
        $this->resetPage();
    }

    public function render()
    {
        $query = SorteoJubilado::with(['user', 'genero', 'adscripcion', 'categoria', 'turno'])
            ->orderByDesc('id');

        if (trim($this->tableSearch) !== '') {
            $search = trim($this->tableSearch);
            $query->where(function ($q) use ($search) {
                $q->where('folio', 'like', "%{$search}%")
                    ->orWhere('matricula', 'like', "%{$search}%")
                    ->orWhere('nombre_completo', 'like', "%{$search}%")
                    ->orWhere('correo', 'like', "%{$search}%")
                    ->orWhere('telefono', 'like', "%{$search}%")
                    ->orWhere('curp', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('employee_id', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('adscripcion', fn($aq) => $aq->where('nombre', 'like', "%{$search}%"))
                    ->orWhereHas('categoria', fn($cq) => $cq->where('nombre', 'like', "%{$search}%"));
            });
        }

        if ($this->filterAdscripcion !== '') {
            $query->where('adscripcion_id', (int) $this->filterAdscripcion);
        }

        if ($this->filterTurno !== '') {
            $query->where('turno_id', (int) $this->filterTurno);
        }

        $registros = $query->paginate($this->perPage);
        $totalRegistros = SorteoJubilado::count();
        $ultimoFolio = SorteoJubilado::latest('id')->value('folio') ?? '—';

        return view('livewire.admin.sorteo-jubilados-manager', [
            'registros'      => $registros,
            'totalRegistros' => $totalRegistros,
            'ultimoFolio'    => $ultimoFolio,
            'adscripciones'  => Adscripcion::activos()->get(['id', 'nombre']),
            'turnos'         => Turno::activos()->get(['id', 'nombre']),
        ]);
    }
}
