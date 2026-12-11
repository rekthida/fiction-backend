<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Story;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    // ==========================================
    // 1. GET ALL CHAPTERS
    // GET /api/stories/{story}/chapters
    // ==========================================

    public function index($storyId)
    {
        $story = Story::find($storyId);

        if (!$story) {
            return response()->json([
                'success' => false,
                'message' => 'Story not found.',
            ], 404);
        }

        $chapters = $story->chapters()
            ->latest('chapter_number')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Chapters retrieved successfully.',
            'data' => $chapters,
        ]);
    }

    // ==========================================
    // 2. CREATE CHAPTER
    // POST /api/stories/{story}/chapters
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
            'title' => 'required|string|max:200',
            'chapter_number' => 'required|numeric|min:0|unique:chapters,chapter_number,NULL,id,story_id,' . $storyId,
            'content_type' => 'sometimes|in:text,image',
            'status' => 'sometimes|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
        ]);

        if (($validated['status'] ?? 'draft') === 'published') {
            $validated['published_at'] = $validated['published_at'] ?? now();
        }

        $chapter = $story->chapters()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Chapter created successfully.',
            'data' => $chapter,
        ], 201);
    }

    // ==========================================
    // 3. GET CHAPTER DETAIL
    // GET /api/chapters/{id}
    // ==========================================

    public function show($id)
    {
        $chapter = Chapter::with('story')->find($id);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Chapter retrieved successfully.',
            'data' => $chapter,
        ]);
    }

    // ==========================================
    // 4. UPDATE CHAPTER
    // PUT /api/chapters/{id}
    // ==========================================

    public function update(Request $request, $id)
    {
        $chapter = Chapter::find($id);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:200',
            'chapter_number' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
                'unique:chapters,chapter_number,' . $chapter->id . ',id,story_id,' . $chapter->story_id,
            ],
            'content_type' => 'sometimes|in:text,image',
            'status' => 'sometimes|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
        ]);

        if (
            ($validated['status'] ?? null) === 'published' &&
            $chapter->status !== 'published'
        ) {
            $validated['published_at'] = $validated['published_at'] ?? now();
        }

        $chapter->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Chapter updated successfully.',
            'data' => $chapter,
        ]);
    }

    // ==========================================
    // 5. DELETE CHAPTER
    // DELETE /api/chapters/{id}
    // ==========================================

    public function destroy($id)
    {
        $chapter = Chapter::find($id);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        $chapter->delete();

        return response()->json([
            'success' => true,
            'message' => 'Chapter deleted successfully.',
        ]);
    }
}
