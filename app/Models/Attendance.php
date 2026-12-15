<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'user_latitude',
        'user_longitude',
        'distance_meters',
        'verified',
        'checked_in_at',
        'registered_by',
    ];

    /**
     * Mantener oculto registered_by en la serialización JSON para no alterar
     * el contrato de respuestas de la API móvil.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'registered_by',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
        'verified' => 'boolean',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Administrador que registró manualmente la asistencia (null si fue por QR del usuario).
     */
    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}
