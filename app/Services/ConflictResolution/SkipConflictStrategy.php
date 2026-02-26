<?php

namespace App\Services\ConflictResolution;

use App\Contracts\ConflictResolution\ConflictResolutionStrategyInterface;
use App\Models\CltLayup;
use App\Models\CltLayer;

class SkipConflictStrategy implements ConflictResolutionStrategyInterface
{
    /**
     * Skip logic: do nothing, just keep the existing data.
     */
    public function resolveLayupConflict(CltLayup $existingLayup, array $importedLayupData): void
    {
        // Skip Conflict: Keep current data, ignore incoming change.
    }

    /**
     * Skip logic: do nothing, retain the existing layer order.
     */
    public function resolveLayerConflict(CltLayer $existingLayer, array $importedLayerData): void
    {
        // Skip Conflict: Keep current data, ignore incoming change.
    }
}
