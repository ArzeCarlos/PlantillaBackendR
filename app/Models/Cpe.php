<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cpe extends Model
{
    protected $table = 'cpe';

    protected $fillable = [
        'nombre',
        'ip',
        'mac',
        'nodo_id',
        'ubicacion',
        'estado',
        'observaciones',
        'control_mb',
        'ultimo_latido',
        'token_heartbeat',
        'lat',
        'lng',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'creado_en' => 'datetime',
        'actualizado_en' => 'datetime',
        'ultimo_latido' => 'datetime',
        'lat' => 'float',
        'lng' => 'float',
    ];

    protected $hidden = [
        'token_heartbeat',
    ];

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    // Relación: un CPE pertenece a un nodo
    public function nodo(): BelongsTo
    {
        return $this->belongsTo(Nodo::class, 'nodo_id');
    }

    // Relación: un CPE tiene muchos tickets
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'cliente_id');
    }

    // Scope para CPE activos
    public function scopeActivos($query)
    {
        return $query->where('estado', true);
    }
}
