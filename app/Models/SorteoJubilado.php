<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SorteoJubilado extends Model
{
    use HasFactory;

    protected $table = 'sorteo_jubilados';

    protected $fillable = [
        'user_id',
        'folio',
        'matricula',
        'nombre_completo',
        'telefono',
        'correo',
        'curp',
        'edad',
        'genero_id',
        'adscripcion_id',
        'categoria_id',
        'turno_id',
        'tarjeton_pago_path',
        'tarjeton_pago_nombre',
        'tarjeton_pago_size',
    ];

    protected $casts = [
        'edad' => 'integer',
        'tarjeton_pago_size' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $registro) {
            if (!empty($registro->curp)) {
                $registro->curp = strtoupper(trim($registro->curp));
            }
            if (!empty($registro->matricula)) {
                $registro->matricula = trim($registro->matricula);
            }
            if (!empty($registro->nombre_completo)) {
                $registro->nombre_completo = trim($registro->nombre_completo);
            }
        });

        static::created(function (self $registro) {
            if (empty($registro->folio)) {
                $registro->folio = self::formatearFolio($registro->id);
                $registro->saveQuietly();
            }
        });
    }

    public static function formatearFolio(int $id): string
    {
        return 'SJ-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
    }

    public function getParticipanteNombreAttribute(): string
    {
        return $this->nombre_completo ?: ($this->user?->name ?? 'Sin nombre');
    }

    public function getParticipanteMatriculaAttribute(): string
    {
        return $this->matricula ?: ($this->user?->employee_id ?? 'Sin matrícula');
    }

    public function getParticipanteCorreoAttribute(): string
    {
        return $this->correo ?: ($this->user?->email ?? 'N/A');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function genero()
    {
        return $this->belongsTo(Genero::class);
    }

    public function adscripcion()
    {
        return $this->belongsTo(Adscripcion::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class);
    }
}
