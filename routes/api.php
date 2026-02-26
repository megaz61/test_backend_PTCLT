<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CltLayupController;
use App\Http\Controllers\CltLayerController;

Route::apiResource('suppliers', SupplierController::class);
Route::apiResource('suppliers.layups', CltLayupController::class);
Route::apiResource('suppliers.layups.layers', CltLayerController::class);

use App\Http\Controllers\SupplierImportExportController;

Route::get('suppliers/{supplier}/export', [SupplierImportExportController::class, 'export']);
Route::post('suppliers/import', [SupplierImportExportController::class, 'import']);
