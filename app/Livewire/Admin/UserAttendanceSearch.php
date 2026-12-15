<?php

namespace App\Livewire\Admin;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Event;
use App\Models\PendingAttendance;
use App\Models\User;
use Illuminate\Database\QueryException;
use Livewire\Component;

class UserAttendanceSearch extends Component
{
    public $employee_id = '';
    public $user = null;
    public $employee = null;
    public $showResults = false;
    public $totalAttendances = 0;
    public $confirmedAttendances = 0;
    public $pendingAttendances = 0;

    // Registro manual de asistencia a eventos no registrados
    public $selectedEventId = '';
    public $availableEvents = [];

    public function searchEmployee()
    {
        $this->validate([
            'employee_id' => 'required|string',
        ], [
            'employee_id.required' => 'Por favor ingresa un número de empleado',
        ]);

        $this->reset(['selectedEventId', 'availableEvents']);
        $this->resetErrorBag('selectedEventId');

        // Buscar usuario registrado
        $this->user = User::where('employee_id', trim($this->employee_id))->first();

        if ($this->user) {
            $this->employee = null;
            $this->refreshUserAttendanceData();
            $this->showResults = true;

            $this->dispatch('notify', [
                'type' => 'success',
                'title' => 'Usuario encontrado',
                'description' => 'Se encontró el usuario: ' . $this->user->name,
            ]);
        } else {
            // No hay usuario registrado, buscar en empleados y asistencias pendientes
            $this->employee = Employee::where('matricula', trim($this->employee_id))->first();

            // Contar solo asistencias pendientes
            $this->confirmedAttendances = 0;
            $this->pendingAttendances = PendingAttendance::where('employee_matricula', trim($this->employee_id))
                ->notMigrated()
                ->count();
            $this->totalAttendances = $this->pendingAttendances;

            $this->showResults = true;

            if ($this->employee && $this->pendingAttendances > 0) {
                $this->dispatch('notify', [
                    'type' => 'info',
                    'title' => 'Empleado sin registro',
                    'description' => 'Se encontró información de ' . $this->employee->nombre_completo . ' con ' . $this->pendingAttendances . ' asistencia(s) pendiente(s)',
                ]);
            } elseif ($this->employee) {
                $this->dispatch('notify', [
                    'type' => 'warning',
                    'title' => 'Sin asistencias',
                    'description' => 'El empleado ' . $this->employee->nombre_completo . ' no tiene asistencias registradas',
                ]);
            } else {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'title' => 'No encontrado',
                    'description' => 'No se encontró ningún registro con la matrícula: ' . $this->employee_id,
                ]);
            }
        }
    }

    /**
     * Registra manualmente la asistencia de un usuario existente a un evento aún no registrado.
     */
    public function registerManualAttendance(): void
    {
        if (!$this->user || !auth()->user()?->isAdmin()) {
            return;
        }

        $this->validate([
            'selectedEventId' => ['required', 'integer', 'exists:events,id'],
        ], [
            'selectedEventId.required' => 'Selecciona un evento para registrar la asistencia.',
            'selectedEventId.exists'   => 'El evento seleccionado no existe.',
        ]);

        $event = Event::findOrFail((int) $this->selectedEventId);

        // Validar que el usuario no tenga ya asistencia en este evento
        $alreadyRegistered = Attendance::where('user_id', $this->user->id)
            ->where('event_id', $event->id)
            ->exists();

        if (!$alreadyRegistered && !empty($this->user->employee_id)) {
            $alreadyRegistered = PendingAttendance::notMigrated()
                ->where('employee_matricula', $this->user->employee_id)
                ->where('event_id', $event->id)
                ->exists();
        }

        if ($alreadyRegistered) {
            $this->addError('selectedEventId', 'Este usuario ya cuenta con asistencia registrada en ese evento.');
            $this->loadAvailableEvents();
            return;
        }

        try {
            Attendance::create([
                'event_id'        => $event->id,
                'user_id'         => $this->user->id,
                'user_latitude'   => $event->latitude ?? 0,
                'user_longitude'  => $event->longitude ?? 0,
                'distance_meters' => 0,
                'verified'        => true,
                'checked_in_at'   => now(),
                'registered_by'   => auth()->id(),
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                $this->addError('selectedEventId', 'Este usuario ya cuenta con asistencia registrada en ese evento.');
                $this->loadAvailableEvents();
                return;
            }

            throw $e;
        }

        $this->selectedEventId = '';
        $this->refreshUserAttendanceData();

        $this->dispatch('manual-attendance-registered');
        $this->dispatch('notify', [
            'type'        => 'success',
            'title'       => 'Asistencia registrada',
            'description' => "Se registró a {$this->user->name} en el evento \"{$event->name}\".",
        ]);
    }

    /**
     * Recalcula contadores de asistencias del usuario y la lista de eventos disponibles (no registrados).
     */
    private function refreshUserAttendanceData(): void
    {
        if (!$this->user) {
            return;
        }

        $this->confirmedAttendances = $this->user->attendances()->count();

        $this->pendingAttendances = !empty($this->user->employee_id)
            ? PendingAttendance::where('employee_matricula', $this->user->employee_id)
                ->notMigrated()
                ->count()
            : 0;

        $this->totalAttendances = $this->confirmedAttendances + $this->pendingAttendances;

        $this->loadAvailableEvents();
    }

    private function loadAvailableEvents(): void
    {
        if (!$this->user) {
            $this->availableEvents = [];
            return;
        }

        $registeredEventIds = Attendance::where('user_id', $this->user->id)
            ->pluck('event_id')
            ->all();

        if (!empty($this->user->employee_id)) {
            $pendingEventIds = PendingAttendance::notMigrated()
                ->where('employee_matricula', $this->user->employee_id)
                ->pluck('event_id')
                ->all();

            $registeredEventIds = array_values(array_unique(array_merge($registeredEventIds, $pendingEventIds)));
        }

        $this->availableEvents = Event::query()
            ->when(!empty($registeredEventIds), fn ($q) => $q->whereNotIn('id', $registeredEventIds))
            ->orderByDesc('start_time')
            ->get(['id', 'name', 'start_time'])
            ->map(fn (Event $event) => [
                'id'    => $event->id,
                'label' => $event->name . ($event->start_time ? ' (' . $event->start_time->format('d/m/Y') . ')' : ''),
            ])
            ->toArray();
    }

    public function clearSearch()
    {
        $this->reset([
            'employee_id',
            'user',
            'employee',
            'showResults',
            'totalAttendances',
            'confirmedAttendances',
            'pendingAttendances',
            'selectedEventId',
            'availableEvents',
        ]);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.user-attendance-search');
    }
}
