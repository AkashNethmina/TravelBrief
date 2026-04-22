<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\PlaceImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaceImageController extends Controller
{
    public function store(Request $request, Place $place): JsonResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'image', 'max:6144'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:255'],
        ]);

        $nextOrder = $place->images()->max('sort_order') ?? -1;
        $created = [];

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('places/gallery', 'public');
            $caption = $request->input("captions.{$index}");

            $created[] = $place->images()->create([
                'image_path' => $path,
                'caption' => $caption ?? null,
                'sort_order' => ++$nextOrder,
            ]);
        }

        $images = collect($created)->map(fn($img) => $img->fresh());

        return response()->json($images, 201);
    }

    public function update(Request $request, PlaceImage $image): JsonResponse
    {
        $request->validate([
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $image->update($request->only('caption', 'sort_order'));

        return response()->json($image->fresh());
    }


    public function destroy(PlaceImage $image): JsonResponse
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['message' => 'Image deleted.']);
    }
}
