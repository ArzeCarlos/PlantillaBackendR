<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nodo extends Model
{
    protected $table = 'nodos';

    protected $fillable = [
        'nombre',
        'tipo',           // mikrotik, ubiquiti, switch, ap
        'ip_interna',
        'ciudad',
        'lat',
        'lng',
        'ssh_tunnel_port',
        'mac',
        'usuario',
        'contrasena',
        'observaciones',
        'estado',
        'ultima_respuesta',
        'id_red',
        'ultimo_latido',
        'token_heartbeat',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'ssh_tunnel_port' => 'integer',
        'estado' => 'boolean',
        'ultima_respuesta' => 'datetime',
        'ultimo_latido' => 'datetime',
        'id_red' => 'integer',
        'creado_en' => 'datetime',
        'actualizado_en' => 'datetime',
    ];

    protected $hidden = [
        'contrasena',
        'token_heartbeat',
    ];

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    // Relación: un nodo pertenece a una red
    public function red(): BelongsTo
    {
        return $this->belongsTo(Red::class, 'id_red');
    }

    // Relación: un nodo tiene muchos CPE
    public function cpes(): HasMany
    {
        return $this->hasMany(Cpe::class, 'nodo_id');
    }
}
