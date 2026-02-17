<?php

namespace App\Services;

use App\Models\Red;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RedService
{
    /**
     * Obtener todas las redes con sus estadísticas
     */
    public function findAll(): array
    {
        try {
            $redes = Red::with(['nodos', 'cpes'])->get();

            $resultado = [];

            foreach ($redes as $red) {
                $switches = $red->nodos->where('tipo', 'mikrotik');
                $aps = $red->nodos->where('tipo', 'ubiquiti');
                $cpes = $red->cpes;

                $resultado[] = [
                    'id' => $red->id,
                    'nombre' => $red->nombre,
                    'ciudad' => $red->ciudad,
                    'lat' => $red->lat,
                    'lng' => $red->lng,
                    'descripcion' => $red->descripcion,
                    'creado_en' => $red->creado_en,
                    'actualizado_en' => $red->actualizado_en,
                    'total_switches' => $switches->count(),
                    'switches_activos' => $switches->where('estado', true)->count(),
                    'switches_online' => $switches->filter(fn($sw) => $sw->ultimo_latido && $sw->ultimo_latido->diffInSeconds(now()) <= 300)->count(),
                    'switches_ids' => $switches->pluck('id')->map(fn($id) => (int)$id),
                    'total_aps' => $aps->count(),
                    'aps_activos' => $aps->where('estado', true)->count(),
                    'aps_online' => $aps->filter(fn($ap) => $ap->ultimo_latido && $ap->ultimo_latido->diffInSeconds(now()) <= 300)->count(),
                    'aps_ids' => $aps->pluck('id')->map(fn($id) => (int)$id),
                    'total_cpes' => $cpes->count(),
                    'cpes_activos' => $cpes->where('estado', true)->count(),
                    'cpes_online' => $cpes->filter(fn($cpe) => $cpe->ultimo_latido && $cpe->ultimo_latido->diffInSeconds(now()) <= 300)->count(),
                    'cpes_ids' => $cpes->pluck('id')->map(fn($id) => (int)$id),
                ];
            }

            return ['success' => true, 'data' => $resultado];

        } catch (\Exception $e) {
            Log::error('Error obteniendo redes: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return ['success' => false, 'error' => 'Error al obtener las redes'];
        }
    }

    /**
     * Obtener una red específica con sus estadísticas
     */
    public function findOne(int $id): array
    {
        try {
            $red = Red::with(['nodos', 'cpes'])->findOrFail($id);

            $switches = $red->nodos->where('tipo', 'mikrotik');
            $aps = $red->nodos->where('tipo', 'ubiquiti');
            $cpes = $red->cpes;

            return [
                'success' => true,
                'data' => [
                    'id' => $red->id,
                    'nombre' => $red->nombre,
                    'ciudad' => $red->ciudad,
                    'lat' => $red->lat,
                    'lng' => $red->lng,
                    'descripcion' => $red->descripcion,
                    'creado_en' => $red->creado_en,
                    'actualizado_en' => $red->actualizado_en,
                    'total_switches' => $switches->count(),
                    'switches_activos' => $switches->where('estado', true)->count(),
                    'switches_online' => $switches->filter(fn($sw) => $sw->ultimo_latido && $sw->ultimo_latido->diffInSeconds(now()) <= 300)->count(),
                    'switches_ids' => $switches->pluck('id')->map(fn($id) => (int)$id),
                    'total_aps' => $aps->count(),
                    'aps_activos' => $aps->where('estado', true)->count(),
                    'aps_online' => $aps->filter(fn($ap) => $ap->ultimo_latido && $ap->ultimo_latido->diffInSeconds(now()) <= 300)->count(),
                    'aps_ids' => $aps->pluck('id')->map(fn($id) => (int)$id),
                    'total_cpes' => $cpes->count(),
                    'cpes_activos' => $cpes->where('estado', true)->count(),
                    'cpes_online' => $cpes->filter(fn($cpe) => $cpe->ultimo_latido && $cpe->ultimo_latido->diffInSeconds(now()) <= 300)->count(),
                    'cpes_ids' => $cpes->pluck('id')->map(fn($id) => (int)$id),
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Error obteniendo la red ' . $id . ': ' . $e->getMessage());
            return ['success' => false, 'error' => 'Red no encontrada'];
        }
    }

    /**
     * Crear nueva red y asociar nodos/CPEs
     */
    public function create(array $data): array
    {
        try {
            if (empty($data['nombre']) || empty($data['ciudad'])) {
                return ['success' => false, 'error' => 'Faltan campos obligatorios'];
            }

            $red = Red::create([
                'nombre' => $data['nombre'],
                'ciudad' => $data['ciudad'],
                'lat' => $data['lat'] ?? null,
                'lng' => $data['lng'] ?? null,
                'descripcion' => $data['descripcion'] ?? null,
            ]);

            $switches = collect($data['switches'] ?? [])->map(fn($id) => (int)$id)->filter()->unique();
            $aps = collect($data['aps'] ?? [])->map(fn($id) => (int)$id)->filter()->unique();
            $cpes = collect($data['cpes'] ?? [])->map(fn($id) => (int)$id)->filter()->unique();

            $red->switches()->sync($switches);
            $red->aps()->sync($aps);
            $red->cpes()->sync($cpes);

            return ['success' => true, 'message' => 'Red y equipos asociados correctamente', 'data' => $red];

        } catch (\Exception $e) {
            Log::error('Error creando la red: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return ['success' => false, 'error' => 'Error al crear la red'];
        }
    }

    /**
     * Actualizar una red existente
     */
    public function update(int $id, array $data): array
    {
        try {
            $red = Red::findOrFail($id);

            $red->update([
                'nombre' => $data['nombre'] ?? $red->nombre,
                'ciudad' => $data['ciudad'] ?? $red->ciudad,
                'lat' => $data['lat'] ?? $red->lat,
                'lng' => $data['lng'] ?? $red->lng,
                'descripcion' => $data['descripcion'] ?? $red->descripcion,
            ]);

            $switches = collect($data['switches'] ?? [])->map(fn($id) => (int)$id)->filter()->unique();
            $aps = collect($data['aps'] ?? [])->map(fn($id) => (int)$id)->filter()->unique();
            $cpes = collect($data['cpes'] ?? [])->map(fn($id) => (int)$id)->filter()->unique();

            $red->switches()->sync($switches);
            $red->aps()->sync($aps);
            $red->cpes()->sync($cpes);

            return ['success' => true, 'message' => 'Red actualizada correctamente', 'data' => $red];

        } catch (\Exception $e) {
            Log::error('Error actualizando red ' . $id . ': ' . $e->getMessage());
            return ['success' => false, 'error' => 'Error al actualizar la red'];
        }
    }

    /**
     * Eliminar una red
     */
    public function delete(int $id): array
    {
        try {
            $red = Red::findOrFail($id);
            $red->delete();

            return ['success' => true, 'message' => 'Red eliminada correctamente'];

        } catch (\Exception $e) {
            Log::error('Error eliminando red ' . $id . ': ' . $e->getMessage());
            return ['success' => false, 'error' => 'Error al eliminar la red'];
        }
    }
}
