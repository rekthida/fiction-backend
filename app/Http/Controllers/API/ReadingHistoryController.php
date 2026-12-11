<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;

class ReadingHistoryController extends Controller
{
    // ==========================================
    // 1. GET USER READING HISTORY
    // GET /api/user/reading-histories
    // ==========================================

    public function index(Request $request)
    {
        $histories = ReadingHistory::with([
            'chapter.story'
        ])
            ->where('user_id', $request->user()->id)
            ->latest('last_read_at')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Reading histories retrieved successfully.',
            'data' => $histories,
        ]);
    }

    // ==========================================
    // 2. SAVE READING PROGRESS
    // POST /api/user/reading-histories
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'chapter_id' => 'required|exists:chapters,id',
            'last_page' => 'nullable|integer|min:1',
            'progress' => 'sometimes|numeric|min:0|max:100',
        ]);

        $chapter = Chapter::find($validated['chapter_id']);

        if ($chapter->status !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'This chapter is not available for reading.',
            ], 422);
        }

        $history = ReadingHistory::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'chapter_id' => $validated['chapter_id'],
            ],
            [
                'last_page' => $validated['last_page'] ?? null,
                'progress' => $validated['progress'] ?? 0,
                'last_read_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Reading progress saved successfully.',
            'data' => $history->load('chapter.story'),
        ], 200);
    }

    // ==========================================
    // 3. GET READING HISTORY DETAIL
    // GET /api/user/reading-histories/{id}
    // ==========================================

    public function show(Request $request, $id)
    {
        $history = ReadingHistory::with('chapter.story')
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$history) {
            return response()->json([
                'success' => false,
                'message' => 'Reading history not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Reading history retrieved successfully.',
            'data' => $history,
        ]);
    }

    // ==========================================
    // 4. DELETE READING HISTORY
    // DELETE /api/user/reading-histories/{id}
    // ==========================================

    public function destroy(Request $request, $id)
    {
        $history = ReadingHistory::where('user_id', $request->user()->id)
            ->find($id);

        if (!$history) {
            return response()->json([
                'success' => false,
                'message' => 'Reading history not found.',
            ], 404);
        }

        $history->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reading history deleted successfully.',
        ]);
    }

    // ==========================================
    // 5. CLEAR ALL READING HISTORY
    // DELETE /api/user/reading-histories
    // ==========================================

    public function clear(Request $request)
    {
        ReadingHistory::where('user_id', $request->user()->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'All reading histories cleared successfully.',
        ]);
    }
    // ==========================================
    // 6. GET ALL READING HISTORIES (ADMIN)
    // GET /api/admin/reading-histories
    // ==========================================

    public function adminIndex()
    {
        $histories = ReadingHistory::with([
            'user:id,name,email',
            'chapter.story'
        ])
            ->latest('last_read_at')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'All reading histories retrieved successfully.',
            'data' => $histories,
        ]);
    }

    // ==========================================
    // 7. GET READING HISTORY DETAIL (ADMIN)
    // GET /api/admin/reading-histories/{id}
    // ==========================================

    public function adminShow($id)
    {
        $history = ReadingHistory::with([
            'user:id,name,email',
            'chapter.story'
        ])
            ->find($id);

        if (!$history) {
            return response()->json([
                'success' => false,
                'message' => 'Reading history not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Reading history retrieved successfully.',
            'data' => $history,
        ]);
    }

    // ==========================================
    // 8. DELETE READING HISTORY (ADMIN)
    // DELETE /api/admin/reading-histories/{id}
    // ==========================================

    public function adminDestroy($id)
    {
        $history = ReadingHistory::find($id);

        if (!$history) {
            return response()->json([
                'success' => false,
                'message' => 'Reading history not found.',
            ], 404);
        }

        $history->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reading history deleted successfully.',
        ]);
    }
}
