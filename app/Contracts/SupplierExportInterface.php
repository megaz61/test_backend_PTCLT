<?php

namespace App\Contracts;

use App\Models\Supplier;

interface SupplierExportInterface
{
    /**
     * Export a supplier and its related layups & layers.
     * 
     * @param Supplier $supplier
     * @return array
     */
    public function export(Supplier $supplier): array;
}
