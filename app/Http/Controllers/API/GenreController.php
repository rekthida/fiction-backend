<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GenreController extends Controller
{
    // ==========================================
    // 1. GET ALL GENRES
    // GET /api/user/genres
    // GET /api/admin/genres
    // ==========================================

    public function index()
    {
        $query = Genre::query();

        // Users can only see active genres
        // Admins can see all genres
        if (auth()->user()->role !== 'admin') {
            $query->where('is_active', true);
        }

        $genres = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Genres retrieved successfully.',
            'data' => $genres,
        ], 200);
    }

    // ==========================================
    // 2. CREATE GENRE
    // POST /api/admin/genres
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:genres,name',
            'slug' => 'nullable|string|max:120|unique:genres,slug',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        if (Genre::where('slug', $validated['slug'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This genre slug already exists.',
            ], 422);
        }

        $genre = Genre::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Genre created successfully.',
            'data' => $genre,
        ], 201);
    }

    // ==========================================
    // 3. GET GENRE BY ID
    // GET /api/user/genres/{genre}
    // ==========================================

    public function show(Genre $genre)
    {
        // Prevent users from viewing inactive genres
        if (auth()->user()->role !== 'admin' && !$genre->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Genre not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Genre retrieved successfully.',
            'data' => $genre,
        ], 200);
    }

    // ==========================================
    // 4. UPDATE GENRE
    // PUT /api/admin/genres/{genre}
    // ==========================================

    public function update(Request $request, Genre $genre)
    {
        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('genres', 'name')->ignore($genre->id),
            ],
            'slug' => [
                'sometimes',
                'nullable',
                'string',
                'max:120',
                Rule::unique('genres', 'slug')->ignore($genre->id),
            ],
            'description' => 'sometimes|nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        if (isset($validated['name']) && !isset($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        if (
            isset($validated['slug']) &&
            Genre::where('slug', $validated['slug'])
                ->where('id', '!=', $genre->id)
                ->exists()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'This genre slug already exists.',
            ], 422);
        }

        $genre->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Genre updated successfully.',
            'data' => $genre->fresh(),
        ], 200);
    }

    // ==========================================
    // 5. DELETE GENRE
    // DELETE /api/admin/genres/{genre}
    // ==========================================

    public function destroy(Genre $genre)
    {
        $genre->delete();

        return response()->json([
            'success' => true,
            'message' => 'Genre deleted successfully.',
        ], 200);
    }
}
