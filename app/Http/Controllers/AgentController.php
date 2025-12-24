<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        return response()->json(Agent::with('market')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'market_id' => 'required|exists:markets,id',
            'name' => 'required|string',
            'email' => 'nullable|email',
            'contact_person' => 'nullable|string'
        ]);

        $agent = Agent::create($validated);
        return response()->json($agent, 201);
    }

    public function show(Agent $agent)
    {
        return response()->json($agent->load(['market', 'quotations']));
    }

    public function update(Request $request, Agent $agent)
    {
        $agent->update($request->all());
        return response()->json($agent);
    }

    public function destroy(Agent $agent)
    {
        $agent->delete();
        return response()->json(['message' => 'Agent deleted']);
    }
}
