<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePlaceRequest;
use App\Http\Requests\Admin\UpdatePlaceRequest;
use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{

    public function index(Request $request): JsonResponse
    {
        $places = Place::with(['category', 'images'])
            ->orderBy('name')
            ->get();

        return response()->json($places);
    }


    public function categories(): JsonResponse
    {
        $categories = Category::orderBy('category_name')->get(['id', 'category_name']);

        return response()->json($categories);
    }


    public function store(StorePlaceRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')
                ->store('places', 'public');
        }

        unset($data['thumbnail']);

        $place = Place::create($data);

        return response()->json($place->load(['category', 'images']), 201);
    }

    public function update(UpdatePlaceRequest $request, Place $place): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($place->thumbnail_path) {
                Storage::disk('public')->delete($place->thumbnail_path);
            }
            $data['thumbnail_path'] = $request->file('thumbnail')
                ->store('places', 'public');
        }

        unset($data['thumbnail']);

        $place->update($data);

        return response()->json($place->fresh()->load(['category', 'images']));
    }

    public function destroy(Place $place): JsonResponse
    {
        if ($place->thumbnail_path) {
            Storage::disk('public')->delete($place->thumbnail_path);
        }

        foreach ($place->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $place->delete();

        return response()->json(['message' => 'Place deleted successfully.']);
    }
}
