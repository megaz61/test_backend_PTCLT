<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\CltLayup;
use App\Models\CltLayer;
use App\Http\Requests\StoreCltLayerRequest;
use App\Http\Requests\UpdateCltLayerRequest;

class CltLayerController extends Controller
{
    public function index(Supplier $supplier, CltLayup $layup)
    {
        return response()->json($layup->layers()->orderBy('layer_order')->get());
    }

    public function store(StoreCltLayerRequest $request, Supplier $supplier, CltLayup $layup)
    {
        $layer = $layup->layers()->create($request->validated());
        return response()->json($layer, 201);
    }

    public function show(Supplier $supplier, CltLayup $layup, CltLayer $layer)
    {
        return response()->json($layer);
    }

    public function update(UpdateCltLayerRequest $request, Supplier $supplier, CltLayup $layup, CltLayer $layer)
    {
        $layer->update($request->validated());
        return response()->json($layer);
    }

    public function destroy(Supplier $supplier, CltLayup $layup, CltLayer $layer)
    {
        $layer->delete();
        return response()->json(null, 204);
    }
}
