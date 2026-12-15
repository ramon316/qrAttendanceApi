<?php

namespace Tests\Feature;

use App\Livewire\Admin\UserAttendanceSearch;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManualAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_register_manual_attendance_only_for_unregistered_events_and_api_json_hides_registered_by(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $worker = User::factory()->create([
            'role'        => 'user',
            'name'        => 'Pedro Ramírez',
            'employee_id' => '55443322',
        ]);

        $eventAlreadyAttended = Event::create([
            'name'           => 'Asamblea Enero',
            'description'    => 'Evento previo',
            'latitude'       => 28.6329957,
            'longitude'      => -106.0691004,
            'address'        => 'Chihuahua',
            'allowed_radius' => 100,
            'start_time'     => now()->subDays(5),
            'end_time'       => now()->subDays(5)->addHours(2),
            'active'         => true,
            'user_id'        => $admin->id,
        ]);

        $eventPending = Event::create([
            'name'           => 'Congreso Seccional',
            'description'    => 'Evento disponible',
            'latitude'       => 28.6350000,
            'longitude'      => -106.0700000,
            'address'        => 'Chihuahua Centro',
            'allowed_radius' => 100,
            'start_time'     => now(),
            'end_time'       => now()->addHours(3),
            'active'         => true,
            'user_id'        => $admin->id,
        ]);

        // El usuario ya asistió al primer evento
        Attendance::create([
            'event_id'        => $eventAlreadyAttended->id,
            'user_id'         => $worker->id,
            'user_latitude'   => 28.6329957,
            'user_longitude'  => -106.0691004,
            'distance_meters' => 12.5,
            'verified'        => true,
            'checked_in_at'   => now()->subDays(5),
        ]);

        // 1. Buscar al usuario: solo debe listar el evento no registrado ("Congreso Seccional")
        $component = Livewire::actingAs($admin)
            ->test(UserAttendanceSearch::class)
            ->set('employee_id', '55443322')
            ->call('searchEmployee')
            ->assertSet('confirmedAttendances', 1);

        $available = $component->get('availableEvents');
        $this->assertCount(1, $available);
        $this->assertSame($eventPending->id, $available[0]['id']);

        // 2. Registrar asistencia manual
        $component
            ->set('selectedEventId', $eventPending->id)
            ->call('registerManualAttendance')
            ->assertHasNoErrors()
            ->assertSet('confirmedAttendances', 2)
            ->assertSet('totalAttendances', 2)
            ->assertDispatched('manual-attendance-registered');

        // 3. Verificar en BD que quedó guardado registered_by con el ID del administrador
        $manualAttendance = Attendance::where('user_id', $worker->id)
            ->where('event_id', $eventPending->id)
            ->firstOrFail();

        $this->assertSame($admin->id, $manualAttendance->registered_by);
        $this->assertTrue($manualAttendance->verified);
        $this->assertCount(0, $component->get('availableEvents'));

        // 4. Verificar que la API móvil NO expone registered_by en el JSON
        $apiResponse = $this->actingAs($worker, 'sanctum')
            ->getJson('/api/attendances/my')
            ->assertOk();

        $firstAttendance = $apiResponse->json('attendances.0');
        $this->assertArrayNotHasKey('registered_by', $firstAttendance);
    }
}
