<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $itineraries = Itinerary::where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(fn($it) => [
                'id'              => $it->id,
                'plan_name'       => $it->plan_name,
                'place_count'     => count($it->plan_data ?? []),
                'is_ai_generated' => $it->is_ai_generated,
                'created_at'      => $it->created_at,
            ]);

        return response()->json([
            'stats' => [
                'total_itineraries' => $itineraries->count(),
                'total_places'      => $itineraries->sum('place_count'),
                'ai_generated'      => $itineraries->where('is_ai_generated', true)->count(),
            ],
            'itineraries' => $itineraries,
        ]);
    }
}
