<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\QuotationItinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quotations = Quotation::with('agent.market')->latest()->paginate(10);
        return response()->json($quotations);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'customer_name' => 'required|string|max:255',
            'pax_adults' => 'required|integer|min:1',
            'pax_children' => 'nullable|integer|min:0',
            'arrival_date' => 'nullable|date',
            'departure_date' => 'nullable|date|after_or_equal:arrival_date',
            'currency' => 'required|string|size:3',
            'itinerary' => 'array',
            'itinerary.*.day_number' => 'required|integer',
            'itinerary.*.title' => 'nullable|string',
            'itinerary.*.description' => 'nullable|string',
            'itinerary.*.hotel_name' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Generate a unique quote number (e.g., Q-20231025-001)
            $quoteNumber = 'Q-' . date('Ymd') . '-' . rand(100, 999);

            $quotation = Quotation::create([
                'quote_number' => $quoteNumber,
                'agent_id' => $validated['agent_id'],
                'customer_name' => $validated['customer_name'],
                'pax_adults' => $validated['pax_adults'],
                'pax_children' => $validated['pax_children'] ?? 0,
                'arrival_date' => $validated['arrival_date'],
                'departure_date' => $validated['departure_date'],
                'currency' => $validated['currency'],
                'status' => 'draft',
            ]);

            if (!empty($validated['itinerary'])) {
                foreach ($validated['itinerary'] as $day) {
                    $quotation->itinerary()->create($day);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Quotation created successfully',
                'quotation' => $quotation->load('itinerary')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create quotation: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Quotation $quotation)
    {
        return response()->json($quotation->load(['agent.market', 'itinerary']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'customer_name' => 'sometimes|string|max:255',
            'pax_adults' => 'sometimes|integer|min:1',
            'status' => 'sometimes|in:draft,sent,accepted,rejected',
            // ... other fields
        ]);

        $quotation->update($validated);

        return response()->json([
            'message' => 'Quotation updated successfully',
            'quotation' => $quotation
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quotation $quotation)
    {
        $quotation->delete();
        return response()->json(['message' => 'Quotation deleted successfully']);
    }
}
