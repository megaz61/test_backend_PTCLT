<?php

namespace App\Services;

use App\Contracts\SupplierExportInterface;
use App\Models\Supplier;

class SupplierExportService implements SupplierExportInterface
{
    public function export(Supplier $supplier): array
    {
        // Eager load nested relationships to prevent N+1 queries 
        // as highlighted in the architectural plan
        $supplier->load('layups.layers');
        
        // Return raw array representation. Controller will handle JSON conversion.
        return $supplier->toArray();
    }
}
