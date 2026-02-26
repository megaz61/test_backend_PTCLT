<?php

namespace App\Services;

use App\Contracts\SupplierImportInterface;
use App\Contracts\ConflictResolution\ConflictResolutionStrategyInterface;
use App\Models\Supplier;
use App\Models\CltLayup;
use App\Models\CltLayer;
use Illuminate\Support\Facades\DB;
use App\Services\ConflictResolution\SkipConflictStrategy;
use App\Services\ConflictResolution\OverwriteConflictStrategy;
use App\Services\ConflictResolution\DuplicateConflictStrategy;
use InvalidArgumentException;

class SupplierImportService implements SupplierImportInterface
{
    protected array $strategies = [];

    public function __construct()
    {
        $this->strategies = [
            'skip' => new SkipConflictStrategy(),
            'overwrite' => new OverwriteConflictStrategy(),
            'duplicate' => new DuplicateConflictStrategy(),
        ];
    }

    public function import(array $data, string $strategyKey = 'skip'): array
    {
        if (!isset($this->strategies[$strategyKey]) && $strategyKey !== 'reject') {
            throw new InvalidArgumentException("Unsupported strategy: {$strategyKey}");
        }

        $strategy = $this->strategies[$strategyKey] ?? null;

        // Perform everything in a DB transaction
        return DB::transaction(function () use ($data, $strategy, $strategyKey) {
            
            // 1. Process Supplier
            $supplier = Supplier::updateOrCreate(
                ['name' => $data['name']] // Assume unique name for base matching
            );

            $results = [
                'supplier_id' => $supplier->id,
                'layups_processed' => 0,
                'layers_processed' => 0,
                'conflicts_resolved' => 0,
            ];

            // 2. Process Layups
            if (isset($data['layups']) && is_array($data['layups'])) {
                foreach ($data['layups'] as $layupData) {
                    $this->processLayup($supplier, $layupData, $strategy, $strategyKey, $results);
                }
            }

            return $results;
        });
    }

    protected function processLayup(
        Supplier $supplier, 
        array $layupData, 
        ?ConflictResolutionStrategyInterface $strategy, 
        string $strategyKey,
        array &$results
    ) {
        $existingLayup = CltLayup::where('supplier_id', $supplier->id)
            ->where('name', $layupData['name'])
            ->first();

        $layupObj = null;

        if ($existingLayup) {
            // CONFLICT LAYER 1: Layup exists
            if ($strategyKey === 'reject') {
                throw new \Exception("Import Rejected: Layup {$layupData['name']} already exists.");
            }

            if ($strategyKey === 'duplicate') {
                $layupObj = CltLayup::create([
                    'supplier_id' => $supplier->id,
                    'name' => $layupData['name'] . ' (imported-' . time() . ')',
                ]);
            } else {
                // Skips or Overwrite (both retain existing instance for processing nested layers)
                $strategy->resolveLayupConflict($existingLayup, $layupData);
                $layupObj = $existingLayup;
            }
            $results['conflicts_resolved']++;
        } else {
            // New Layup
            $layupObj = CltLayup::create([
                'supplier_id' => $supplier->id,
                'name' => $layupData['name']
            ]);
        }

        $results['layups_processed']++;

        // 3. Process Layers for this layup
        if (isset($layupData['layers']) && is_array($layupData['layers'])) {
            foreach ($layupData['layers'] as $layerData) {
                $this->processLayer($layupObj, $layerData, $strategy, $strategyKey, $results);
            }
        }
    }

    protected function processLayer(
        CltLayup $layup,
        array $layerData,
        ?ConflictResolutionStrategyInterface $strategy, 
        string $strategyKey,
        array &$results
    ) {
        $existingLayer = CltLayer::where('layup_id', $layup->id)
            ->where('layer_order', $layerData['layer_order'])
            ->first();

        if ($existingLayer) {
            // Conflict Detection Rule 2: Order exists, CHECK DIMENSIONS
            $isConflict = (
                (float)$existingLayer->thickness !== (float)$layerData['thickness'] ||
                (float)$existingLayer->width !== (float)$layerData['width'] ||
                (float)$existingLayer->angle !== (float)$layerData['angle']
            );

            if ($isConflict) {
                if ($strategyKey === 'reject') {
                    throw new \Exception("Import Rejected: Layer order {$layerData['layer_order']} conflicts in dimensions.");
                }

                // Applies either Overwrite (updating dims) or Skip (doing nothing)
                if ($strategy) {
                    $strategy->resolveLayerConflict($existingLayer, $layerData);
                }
                $results['conflicts_resolved']++;
            }
        } else {
            // New Layer
            CltLayer::create([
                'layup_id' => $layup->id,
                'layer_order' => $layerData['layer_order'],
                'thickness' => $layerData['thickness'],
                'width' => $layerData['width'],
                'angle' => $layerData['angle'],
            ]);
        }

        $results['layers_processed']++;
    }
}
