<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Story;
use Illuminate\Http\Request;

class StoryGenreController extends Controller
{
    // ==========================================
    // 1. GET ALL GENRES OF A STORY
    // GET /api/stories/{story}/genres
    // ==========================================

    public function index($storyId)
    {
        $story = Story::with('genres')->find($storyId);

        if (!$story) {
            return response()->json([
                'success' => false,
                'message' => 'Story not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Story genres retrieved successfully.',
            'data' => $story->genres,
        ]);
    }

    // ==========================================
    // 2. ASSIGN GENRES TO A STORY
    // POST /api/stories/{story}/genres
    // ==========================================

    public function store(Request $request, $storyId)
    {
        $story = Story::find($storyId);

        if (!$story) {
            return response()->json([
                'success' => false,
                'message' => 'Story not found.',
            ], 404);
        }

        $validated = $request->validate([
            'genre_ids' => 'required|array|min:1',
            'genre_ids.*' => 'required|exists:genres,id',
        ]);

        $genreIds = array_unique($validated['genre_ids']);

        $existingGenreIds = $story->genres()
            ->whereIn('genres.id', $genreIds)
            ->pluck('genres.id')
            ->toArray();

        $newGenreIds = array_diff($genreIds, $existingGenreIds);

        $story->genres()->attach($newGenreIds);

        return response()->json([
            'success' => true,
            'message' => 'Genres assigned successfully.',
            'data' => $story->load('genres')->genres,
        ], 201);
    }

    // ==========================================
    // 3. UPDATE STORY GENRES
    // PUT /api/stories/{story}/genres
    // ==========================================

    public function update(Request $request, $storyId)
    {
        $story = Story::find($storyId);

        if (!$story) {
            return response()->json([
                'success' => false,
                'message' => 'Story not found.',
            ], 404);
        }

        $validated = $request->validate([
            'genre_ids' => 'present|array',
            'genre_ids.*' => 'required|exists:genres,id',
        ]);

        $genreIds = array_unique($validated['genre_ids']);

        $story->genres()->sync($genreIds);

        return response()->json([
            'success' => true,
            'message' => 'Story genres updated successfully.',
            'data' => $story->load('genres')->genres,
        ]);
    }

    // ==========================================
    // 4. REMOVE ONE GENRE FROM A STORY
    // DELETE /api/stories/{story}/genres/{genre}
    // ==========================================

    public function destroy($storyId, $genreId)
    {
        $story = Story::find($storyId);

        if (!$story) {
            return response()->json([
                'success' => false,
                'message' => 'Story not found.',
            ], 404);
        }

        if (!$story->genres()->where('genres.id', $genreId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Genre is not assigned to this story.',
            ], 404);
        }

        $story->genres()->detach($genreId);

        return response()->json([
            'success' => true,
            'message' => 'Genre removed from story successfully.',
        ]);
    }
}