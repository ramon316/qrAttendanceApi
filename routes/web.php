<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*Route::get('/mothers-day-registration', \App\Livewire\Public\MothersDayRegistration::class)
    ->name('mothers-day.registration');*/

Route::get('/privacy', function () {
    return view('public.privacy');
});

// Registro público directo (sin cuenta) para el Sorteo de Jubilados y Pensionados
Route::get('/sorteo-jubilados', function () {
    return view('public.sorteo-jubilados');
})->middleware('throttle:60,1')->name('public.sorteo-jubilados');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'redirect.if.admin',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    Route::get('/my-attendances', function () {
        return view('user.my-attendances');
    })->name('user.my-attendances');

    Route::get('/scan-attendance', function () {
        return view('user.attendance-scanner');
    })->name('user.scan-attendance');

    Route::get('/events/posada-2025', function () {
        // Get or create the Posada 2025 event
        $event = \App\Models\Event::firstOrCreate(
            ['name' => 'Confirmación Posada 2025'],
            [
                'description' => 'Evento de Posada 2025',
                'latitude' => 0,
                'longitude' => 0,
                'address' => 'Por definir',
                'allowed_radius' => 100,
                'start_time' => now(),
                'end_time' => now()->addDays(30),
                'active' => true,
                'user_id' => auth()->id(),
            ]
        );

        return view('user.events.posada-2025', compact('event'));
    })->name('user.events.posada-2025');

    Route::get('/events/sorteo-jubilados', function () {
        return view('user.events.sorteo-jubilados');
    })->name('user.events.sorteo-jubilados');

    Route::get('/events/sorteo-jubilados/{sorteoJubilado}/tarjeton', function (\App\Models\SorteoJubilado $sorteoJubilado) {
        abort_unless(
            auth()->id() === $sorteoJubilado->user_id || auth()->user()->isAdmin(),
            403
        );

        abort_unless(
            \Illuminate\Support\Facades\Storage::disk('local')->exists($sorteoJubilado->tarjeton_pago_path),
            404
        );

        return \Illuminate\Support\Facades\Storage::disk('local')->response(
            $sorteoJubilado->tarjeton_pago_path,
            $sorteoJubilado->tarjeton_pago_nombre ?? ($sorteoJubilado->folio . '-tarjeton.pdf'),
            ['Content-Type' => 'application/pdf']
        );
    })->name('user.events.sorteo-jubilados.tarjeton');
});
