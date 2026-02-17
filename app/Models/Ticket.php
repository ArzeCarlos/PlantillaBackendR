<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $table = 'tickets';

    protected $fillable = [
        'cliente_id',
        'descripcion',
        'observaciones',
        'personal_acargo',
        'estado',
        'prioridad',
        'fecha_reporte',
        'fecha_cierre',
    ];

    protected $casts = [
        'fecha_reporte' => 'datetime',
        'fecha_cierre' => 'datetime',
        'creado_en' => 'datetime',
        'actualizado_en' => 'datetime',
    ];

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    // Relación: un ticket pertenece a un cliente (CPE)
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cpe::class, 'cliente_id');
    }

    // Scopes por estado
    public function scopePendiente($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeEnProgreso($query)
    {
        return $query->where('estado', 'en_progreso');
    }

    public function scopeCompletado($query)
    {
        return $query->where('estado', 'completado');
    }

    public function scopeCancelado($query)
    {
        return $query->where('estado', 'cancelado');
    }

    // Scopes por prioridad
    public function scopeAltaPrioridad($query)
    {
        return $query->where('prioridad', 'alta');
    }

    public function scopeMediaPrioridad($query)
    {
        return $query->where('prioridad', 'media');
    }

    public function scopeBajaPrioridad($query)
    {
        return $query->where('prioridad', 'baja');
    }
}
