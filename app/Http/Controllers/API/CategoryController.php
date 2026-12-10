<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // ==========================================
    // 1. GET ALL CATEGORIES
    // GET /api/categories
    // ==========================================
    public function index()
    {
        $query = Category::query();

        // Only admin can see inactive categories
        if (auth()->user()->role !== 'admin') {
            $query->where('is_active', true);
        }

        $categories = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Categories retrieved successfully.',
            'data' => $categories
        ], 200);
    }

    // ==========================================
    // 2. CREATE CATEGORY
    // POST /api/admin/categories
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'slug' => 'nullable|string|max:120|unique:categories,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        // Ensure generated slug is unique
        if (Category::where('slug', $validated['slug'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This category slug already exists.'
            ], 422);
        }

        $category = Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'data' => $category
        ], 201);
    }

    // ==========================================
    // 3. GET CATEGORY BY ID
    // GET /api/categories/{category}
    // ==========================================

    public function show(Category $category)
    {
        return response()->json([
            'success' => true,
            'message' => 'Category retrieved successfully.',
            'data' => $category
        ], 200);
    }

    // ==========================================
    // 4. UPDATE CATEGORY
    // PUT /api/admin/categories/{category}
    // ==========================================

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('categories', 'slug')->ignore($category->id),
            ],
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        if (isset($validated['name']) && !isset($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        if (
            isset($validated['slug']) &&
            Category::where('slug', $validated['slug'])
            ->where('id', '!=', $category->id)
            ->exists()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'This category slug already exists.'
            ], 422);
        }

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully.',
            'data' => $category->fresh()
        ], 200);
    }

    // ==========================================
    // 5. DELETE CATEGORY
    // DELETE /api/admin/categories/{category}
    // ==========================================

    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.'
        ], 200);
    }
}
