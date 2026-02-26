<?php

namespace App\Contracts\ConflictResolution;

use App\Models\CltLayup;

interface ConflictResolutionStrategyInterface
{
    /**
     * Resolve conflict when a layup already exists.
     * 
     * @param CltLayup $existingLayup
     * @param array $importedLayupData
     * @return void
     */
    public function resolveLayupConflict(CltLayup $existingLayup, array $importedLayupData): void;

    /**
     * Resolve conflict when a layer order already exists but dimensions are different.
     *
     * @param \App\Models\CltLayer $existingLayer
     * @param array $importedLayerData
     * @return void
     */
    public function resolveLayerConflict(\App\Models\CltLayer $existingLayer, array $importedLayerData): void;
}
