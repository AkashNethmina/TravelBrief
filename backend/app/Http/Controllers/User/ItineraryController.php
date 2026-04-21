<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItineraryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plan_name' => 'required|string|max:255',
            'place_ids' => 'required|array|min:1',
            'place_ids.*' => 'integer|exists:places,id',
            'start_time' => 'nullable|string|max:10',
            'ai_result' => 'required|array',
        ]);

        $itinerary = Itinerary::create([
            'user_id' => $request->user()->id,
            'plan_name' => $validated['plan_name'],
            'plan_data' => $validated['place_ids'],
            'start_time' => $validated['start_time'] ?? null,
            'ai_result' => $validated['ai_result'],
            'is_ai_generated' => true,
        ]);

        return response()->json([
            'message' => 'Itinerary saved.',
            'itinerary' => [
                'id' => $itinerary->id,
                'plan_name' => $itinerary->plan_name,
                'created_at' => $itinerary->created_at,
            ],
        ], 201);
    }

    public function show(Itinerary $itinerary): JsonResponse
    {
        // Ensure the itinerary belongs to the requesting user
        if ($itinerary->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Not found.'], 404);
        }

        return response()->json($itinerary);
    }

    public function destroy(Itinerary $itinerary): JsonResponse
    {
        if ($itinerary->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Not found.'], 404);
        }

        $itinerary->delete();

        return response()->json(['message' => 'Itinerary deleted.']);
    }
}
