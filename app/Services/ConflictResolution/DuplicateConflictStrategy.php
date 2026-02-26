<?php

namespace App\Services\ConflictResolution;

use App\Contracts\ConflictResolution\ConflictResolutionStrategyInterface;
use App\Models\CltLayup;
use App\Models\CltLayer;

class DuplicateConflictStrategy implements ConflictResolutionStrategyInterface
{
    /**
     * Note: Duplicate strategy applies at the Layup level only as per requirement: 
     * "Duplicate Layup (Create a new layup with a suffix such as name (imported))"
     */
    public function resolveLayupConflict(CltLayup $existingLayup, array $importedLayupData): void
    {
        // Handled in Import logic recursively (creates entirely new layup).
        // This method signals the importer service to spin a new instance.
        throw new \RuntimeException('DuplicateStrategy requires importer structure spawning.');
    }

    public function resolveLayerConflict(CltLayer $existingLayer, array $importedLayerData): void
    {
        // If duplicating layup, this conflict is bypassed entirely since new layup has no layers yet.
    }
}
