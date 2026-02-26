<?php

namespace App\Contracts;

interface SupplierImportInterface
{
    /**
     * Import a supplier data (JSON-decoded array) and apply resolving strategy for conflicts.
     *
     * @param array $data Input supplier data containing layups and layers
     * @param string $strategy The conflict resolution strategy approach (e.g., 'overwrite', 'skip')
     * @return array Result summary or the imported supplier model
     */
    public function import(array $data, string $strategy = 'skip'): array;
}
