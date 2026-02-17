<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Red extends Model
{
    protected $table = 'redes';

    protected $fillable = [
        'nombre',
        'descripcion',
        'ciudad',
        'lat',
        'lng',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'creado_en' => 'datetime',
        'actualizado_en' => 'datetime',
    ];

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    // Relación: una red tiene muchos nodos
    public function nodos(): HasMany
    {
        return $this->hasMany(Nodo::class, 'id_red');
    }

    // Relación: una red tiene muchos CPE a través de sus nodos
    public function cpes(): HasManyThrough
    {
        return $this->hasManyThrough(Cpe::class, Nodo::class, 'id_red', 'nodo_id');
    }
}
