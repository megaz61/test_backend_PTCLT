<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\CltLayup;
use App\Http\Requests\StoreCltLayupRequest;
use App\Http\Requests\UpdateCltLayupRequest;

class CltLayupController extends Controller
{
    public function index(Supplier $supplier)
    {
        return response()->json($supplier->layups()->latest()->get());
    }

    public function store(StoreCltLayupRequest $request, Supplier $supplier)
    {
        $layup = $supplier->layups()->create($request->validated());
        return response()->json($layup, 201);
    }

    public function show(Supplier $supplier, CltLayup $layup)
    {
        return response()->json($layup->load('layers'));
    }

    public function update(UpdateCltLayupRequest $request, Supplier $supplier, CltLayup $layup)
    {
        $layup->update($request->validated());
        return response()->json($layup);
    }

    public function destroy(Supplier $supplier, CltLayup $layup)
    {
        $layup->delete();
        return response()->json(null, 204);
    }
}
