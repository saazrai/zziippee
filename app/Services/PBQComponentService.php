<?php

namespace App\Services;

use App\Models\PBQ;

class PBQComponentService
{
    /**
     * Update a component's position (and optionally size) within a PBQ.
     *
     * Finds the component by ID in the PBQ's components array, updates its
     * position and optional size, persists the result, and returns the updated
     * component — or null if no matching component was found.
     *
     * @param  array<string, mixed>  $position
     * @param  array<string, mixed>|null  $size
     * @return array<string, mixed>|null
     */
    public function updateComponentPosition(PBQ $pbq, string $componentId, array $position, ?array $size = null): ?array
    {
        $components = $pbq->components ?? [];
        $updated = null;

        foreach ($components as &$component) {
            if ($component['id'] === $componentId) {
                $component['position'] = $position;

                if ($size !== null) {
                    $component['size'] = $size;
                }

                $updated = $component;
                break;
            }
        }

        $pbq->update(['components' => $components]);

        return $updated;
    }
}
