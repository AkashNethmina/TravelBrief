<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Place::with(['category', 'images'])
            ->orderBy('name');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('category_name', $request->category);
            });
        }

        if ($request->filled('limit')) {
            $query->limit((int) $request->limit);
        }

        return response()->json($query->get());
    }

    public function categories(): JsonResponse
    {
        $categories = Category::orderBy('category_name')->get(['id', 'category_name', 'slug']);
        return response()->json($categories);
    }

    public function featured(): JsonResponse
    {
        $places = Place::with(['category', 'images'])
            ->orderBy('name')
            ->limit(6)
            ->get();

        return response()->json($places);
    }

    public function show(Place $place): JsonResponse
    {
        $place->load(['category', 'images']);

        return response()->json($place);
    }
}
