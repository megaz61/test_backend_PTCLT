<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Contracts\SupplierExportInterface;
use App\Contracts\SupplierImportInterface;

class SupplierImportExportController extends Controller
{
    protected SupplierExportInterface $exporter;
    protected SupplierImportInterface $importer;

    public function __construct(SupplierExportInterface $exporter, SupplierImportInterface $importer)
    {
        $this->exporter = $exporter;
        $this->importer = $importer;
    }

    public function export(Supplier $supplier)
    {
        return response()->json($this->exporter->export($supplier));
    }

    public function import(Request $request)
    {
        $request->validate([
            'data' => 'required|array',
            'data.name' => 'required|string',
            'strategy' => 'nullable|string|in:skip,overwrite,duplicate,reject'
        ]);

        try {
            $strategy = $request->input('strategy', 'skip');
            $result = $this->importer->import($request->input('data'), $strategy);
            
            return response()->json([
                'message' => 'Import successful',
                'details' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Import failed',
                'error' => $e->getMessage()
            ], 422);
        }
    }
}
