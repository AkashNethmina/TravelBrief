<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::withCount('places')
            ->orderBy('category_name')
            ->get();

        return response()->json($categories);
    }

    /**
     * Create
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = Category::create([
            'category_name' => $request->category_name,
            'slug' => Str::slug($request->category_name),
        ]);

        return response()->json($category->loadCount('places'), 201);
    }

    /**
     * Update
     */
    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $category->update([
            'category_name' => $request->category_name,
            'slug' => Str::slug($request->category_name),
        ]);

        return response()->json($category->loadCount('places'));
    }

    /**
     * Delete
     */
    public function destroy(Category $category): JsonResponse
    {
        if ($category->places()->exists()) {
            return response()->json([
                'message' => 'Cannot delete a category that has places assigned to it.',
            ], 422);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted successfully.']);
    }
}
