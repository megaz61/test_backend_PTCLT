<?php

namespace App\Services\ConflictResolution;

use App\Contracts\ConflictResolution\ConflictResolutionStrategyInterface;
use App\Models\CltLayup;
use App\Models\CltLayer;

class OverwriteConflictStrategy implements ConflictResolutionStrategyInterface
{
    /**
     * Overwrite Layup logic: In our ERD, layups only have `name`. 
     * Since conflict naturally means the names match, there is essentially nothing to overwrite 
     * at the layup level besides cascading relation, handled at layer level.
     */
    public function resolveLayupConflict(CltLayup $existingLayup, array $importedLayupData): void
    {
        $existingLayup->update([
            'name' => $importedLayupData['name'], // Practically identical but enforced for structural parity
        ]);
    }

    /**
     * Overwrite Layer logic: Replace thickness, width, and angle.
     */
    public function resolveLayerConflict(CltLayer $existingLayer, array $importedLayerData): void
    {
        $existingLayer->update([
            'thickness' => $importedLayerData['thickness'],
            'width' => $importedLayerData['width'],
            'angle' => $importedLayerData['angle'],
        ]);
    }
}
