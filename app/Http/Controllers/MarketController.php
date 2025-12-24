<?php

namespace App\Http\Controllers;

use App\Models\Market;
use Illuminate\Http\Request;

class MarketController extends Controller
{
    public function index()
    {
        return response()->json(Market::with('agents')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:markets,name',
            'code' => 'nullable|string|max:10'
        ]);

        $market = Market::create($validated);
        return response()->json($market, 201);
    }

    public function show(Market $market)
    {
        return response()->json($market->load('agents'));
    }

    public function update(Request $request, Market $market)
    {
        $market->update($request->all());
        return response()->json($market);
    }

    public function destroy(Market $market)
    {
        $market->delete();
        return response()->json(['message' => 'Market deleted']);
    }
}
