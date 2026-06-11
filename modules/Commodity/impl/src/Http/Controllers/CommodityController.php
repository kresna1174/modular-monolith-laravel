<?php

namespace Modules\Commodity\Impl\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Commodity\Impl\Models\Commodity;

class CommodityController extends Controller
{
    public function index()
    {
        return response()->json(Commodity::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:commodities,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $commodity = Commodity::create($validated);

        return response()->json($commodity, 201);
    }

    public function show($id)
    {
        $commodity = Commodity::findOrFail($id);

        return response()->json($commodity);
    }
}
