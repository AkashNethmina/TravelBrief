<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Itinerary;
use App\Models\Place;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        // Top-level counts
        $totalUsers       = User::count();
        $totalPlaces      = Place::count();
        $totalItineraries = Itinerary::count();
        $aiGenerated      = Itinerary::where('is_ai_generated', true)->count();

        // Places broken down by category
        $placesByCategory = Category::withCount('places')
            ->get()
            ->map(fn($cat) => [
                'name'  => $cat->category_name,
                'count' => $cat->places_count,
            ]);

        // Recent 5 registered users
        $recentUsers = User::latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'is_admin', 'created_at']);

        // Recent 5 itineraries
        $recentItineraries = Itinerary::with('user:id,name,email')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($it) => [
                'id'               => $it->id,
                'plan_name'        => $it->plan_name,
                'place_count'      => count($it->plan_data ?? []),
                'is_ai_generated'  => $it->is_ai_generated,
                'created_at'       => $it->created_at,
                'user'             => $it->user ? [
                    'name'  => $it->user->name,
                    'email' => $it->user->email,
                ] : null,
            ]);

        return response()->json([
            'stats' => [
                'total_users'       => $totalUsers,
                'total_places'      => $totalPlaces,
                'total_itineraries' => $totalItineraries,
                'ai_generated'      => $aiGenerated,
            ],
            'places_by_category' => $placesByCategory,
            'recent_users'       => $recentUsers,
            'recent_itineraries' => $recentItineraries,
        ]);
    }
}
