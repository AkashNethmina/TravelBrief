<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItineraryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Itinerary::with('user:id,name,email')->latest();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($q2) use ($q) {
                $q2->where('plan_name', 'like', "%{$q}%")
                   ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%")
                       ->orWhere('email', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('type') && in_array($request->type, ['ai', 'manual'])) {
            $query->where('is_ai_generated', $request->type === 'ai');
        }

        $itineraries = $query->get()->map(fn($it) => [
            'id'              => $it->id,
            'plan_name'       => $it->plan_name,
            'place_count'     => count($it->plan_data ?? []),
            'start_time'      => $it->start_time,
            'is_ai_generated' => $it->is_ai_generated,
            'created_at'      => $it->created_at,
            'user'            => $it->user ? [
                'id'    => $it->user->id,
                'name'  => $it->user->name,
                'email' => $it->user->email,
            ] : null,
        ]);

        return response()->json($itineraries);
    }

    public function destroy(Itinerary $itinerary): JsonResponse
    {
        $itinerary->delete();

        return response()->json(['message' => 'Itinerary deleted successfully.']);
    }
}
