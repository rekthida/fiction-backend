<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;


class GenreController extends Controller
{
    // ==========================================
    // 1. GET ALL GENRES
    // GET /api/genres
    // ==========================================

    public function index(Request $request)
    {
        $query = Genre::query();

        if (!$request->user() || $request->user()->role !== 'admin') {
            $query->where('is_active', true);
        }

        if ($request->filled('search')) {
            $query->where('name', 'ILIKE', '%' . $request->search . '%');
        }

        $genres = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Genres retrieved successfully.',
            'data' => $genres,
        ]);
    }


    // ==========================================
    // 2. GET GENRE DETAILS
    // GET /api/genres/{id}
    // ==========================================

    public function show(Request $request, Genre $genre)
    {
        if (
            !$genre->is_active &&
            (!$request->user() || $request->user()->role !== 'admin')
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Genre not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Genre retrieved successfully.',
            'data' => $genre,
        ]);
    }


    // ==========================================
    // 3. CREATE GENRE
    // POST /api/admin/genres
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:genres,name',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['slug'] = $this->generateSlug($validated['name']);

        $genre = Genre::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Genre created successfully.',
            'data' => $genre,
        ], 201);
    }


    // ==========================================
    // 4. UPDATE GENRE
    // PUT /api/admin/genres/{id}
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

            'description' => 'sometimes|nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = $this->generateSlug(
                $validated['name'],
                $genre->id
            );
        }

        $genre->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Genre updated successfully.',
            'data' => $genre->fresh(),
        ]);
    }


    // ==========================================
    // 5. DELETE GENRE
    // DELETE /api/admin/genres/{id}
    // ==========================================

    public function destroy(Genre $genre)
    {
        if ($genre->stories()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete genre because it is assigned to stories.',
            ], 409);
        }

        $genre->delete();

        return response()->json([
            'success' => true,
            'message' => 'Genre deleted successfully.',
        ]);
    }


    // ==========================================
    // 6. GENERATE UNIQUE SLUG
    // ==========================================

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Genre::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }
}
