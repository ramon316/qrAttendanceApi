<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CctChatController;
use App\Http\Controllers\Api\EventController;
use Illuminate\Support\Facades\Route;

/* Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum'); */

/* public routes */
Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/validate-matricula', [AuthController::class, 'validateMatricula'])->name('validate-matricula');

/* public route event info by qr code */
Route::get('/events/qr/{qrCode}', [EventController::class, 'getByQR'])->name('events.qr');

/* public route CCT RAG query */
Route::post('/cct/preguntar', [CctChatController::class, 'preguntar'])->name('api.cct.preguntar');
Route::get('/cct/conversaciones/{session}', [CctChatController::class, 'verSesion'])->name('api.cct.verSesion');

/* private routes */
Route::middleware('auth:sanctum')->group(function () {
    /* auth */
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('/check-status', [AuthController::class, 'checkStatus'])->name('check-status');

    /* events */
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.delete');

    /* attendances */
    Route::post('/attendances', [AttendanceController::class, 'checkIn'])->name('attendances.checkIn');
    Route::get('/attendances/my', [AttendanceController::class, 'myAttendances'])->name('attendances.my');
    Route::get('/attendances/my/stats', [AttendanceController::class, 'myStats'])->name('attendances.myStats');
    Route::get('/attendances/user/{userId}', [AttendanceController::class, 'userAttendances'])->name('attendances.user');
    Route::get('/attendances/event/{event}', [AttendanceController::class, 'eventAttendances'])->name('attendances.event');
});

/* test routes */
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'Test route',
    ], 200);
})->name('test');
