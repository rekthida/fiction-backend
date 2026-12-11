<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use Illuminate\Http\Request;

class ChapterTextController extends Controller
{
    // ==========================================
    // 1. GET CHAPTER TEXT
    // GET /api/chapters/{chapter}/text
    // ==========================================

    public function show($chapterId)
    {
        $chapter = Chapter::with('chapterText')->find($chapterId);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        if (!$chapter->chapterText) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter text not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Chapter text retrieved successfully.',
            'data' => $chapter->chapterText,
        ]);
    }

    // ==========================================
    // 2. CREATE CHAPTER TEXT
    // POST /api/chapters/{chapter}/text
    // ==========================================

    public function store(Request $request, $chapterId)
    {
        $chapter = Chapter::find($chapterId);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        if ($chapter->content_type !== 'text') {
            return response()->json([
                'success' => false,
                'message' => 'This chapter does not support text content.',
            ], 422);
        }

        if ($chapter->chapterText()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter text already exists. Please update it instead.',
            ], 409);
        }

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $chapterText = $chapter->chapterText()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Chapter text created successfully.',
            'data' => $chapterText,
        ], 201);
    }

    // ==========================================
    // 3. UPDATE CHAPTER TEXT
    // PUT /api/chapters/{chapter}/text
    // ==========================================

    public function update(Request $request, $chapterId)
    {
        $chapter = Chapter::find($chapterId);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        if ($chapter->content_type !== 'text') {
            return response()->json([
                'success' => false,
                'message' => 'This chapter does not support text content.',
            ], 422);
        }

        $chapterText = $chapter->chapterText;

        if (!$chapterText) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter text not found.',
            ], 404);
        }

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $chapterText->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Chapter text updated successfully.',
            'data' => $chapterText,
        ]);
    }

    // ==========================================
    // 4. DELETE CHAPTER TEXT
    // DELETE /api/chapters/{chapter}/text
    // ==========================================

    public function destroy($chapterId)
    {
        $chapter = Chapter::find($chapterId);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        $chapterText = $chapter->chapterText;

        if (!$chapterText) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter text not found.',
            ], 404);
        }

        $chapterText->delete();

        return response()->json([
            'success' => true,
            'message' => 'Chapter text deleted successfully.',
        ]);
    }
}
