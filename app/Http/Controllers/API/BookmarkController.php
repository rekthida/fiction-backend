<?php

namespace App\Http\Controllers\API;


use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use App\Models\Story;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    // ==========================================
    // 1. GET USER BOOKMARKS
    // GET /api/user/bookmarks
    // ==========================================

    public function index(Request $request)
    {
        $bookmarks = Bookmark::with('story')
            ->where('user_id', $request->user()->id)
            ->latest('created_at')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Bookmarks retrieved successfully.',
            'data' => $bookmarks,
        ]);
    }

    // ==========================================
    // 2. ADD BOOKMARK
    // POST /api/user/bookmarks
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'story_id' => 'required|exists:stories,id',
        ]);

        $userId = $request->user()->id;

        $story = Story::find($validated['story_id']);

        if ($story->status !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Only published stories can be bookmarked.',
            ], 422);
        }

        $bookmark = Bookmark::firstOrCreate([
            'user_id' => $userId,
            'story_id' => $validated['story_id'],
        ]);

        if (!$bookmark->wasRecentlyCreated) {
            return response()->json([
                'success' => false,
                'message' => 'Story is already bookmarked.',
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => 'Story bookmarked successfully.',
            'data' => $bookmark->load('story'),
        ], 201);
    }

    // ==========================================
    // 3. REMOVE BOOKMARK
    // DELETE /api/user/bookmarks/{storyId}
    // ==========================================

    public function destroy(Request $request, $storyId)
    {
        $bookmark = Bookmark::where('user_id', $request->user()->id)
            ->where('story_id', $storyId)
            ->first();

        if (!$bookmark) {
            return response()->json([
                'success' => false,
                'message' => 'Bookmark not found.',
            ], 404);
        }

        $bookmark->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bookmark removed successfully.',
        ]);
    }

    // ==========================================
    // 4. CHECK BOOKMARK STATUS
    // GET /api/user/bookmarks/check/{storyId}
    // ==========================================

    public function check(Request $request, $storyId)
    {
        $isBookmarked = Bookmark::where('user_id', $request->user()->id)
            ->where('story_id', $storyId)
            ->exists();

        return response()->json([
            'success' => true,
            'message' => 'Bookmark status retrieved successfully.',
            'data' => [
                'is_bookmarked' => $isBookmarked,
            ],
        ]);
    }

    // ==========================================
    // 5. GET ALL BOOKMARKS (ADMIN)
    // GET /api/admin/bookmarks
    // ==========================================

    public function adminIndex()
    {
        $bookmarks = Bookmark::with(['user', 'story'])
            ->latest('created_at')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'All bookmarks retrieved successfully.',
            'data' => $bookmarks,
        ]);
    }

    // ==========================================
    // 6. GET BOOKMARK DETAIL (ADMIN)
    // GET /api/admin/bookmarks/{id}
    // ==========================================

    public function adminShow($id)
    {
        $bookmark = Bookmark::with(['user', 'story'])
            ->find($id);

        if (!$bookmark) {
            return response()->json([
                'success' => false,
                'message' => 'Bookmark not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bookmark retrieved successfully.',
            'data' => $bookmark,
        ]);
    }

    // ==========================================
    // 7. DELETE BOOKMARK (ADMIN)
    // DELETE /api/admin/bookmarks/{id}
    // ==========================================

    public function adminDestroy($id)
    {
        $bookmark = Bookmark::find($id);

        if (!$bookmark) {
            return response()->json([
                'success' => false,
                'message' => 'Bookmark not found.',
            ], 404);
        }

        $bookmark->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bookmark deleted successfully.',
        ]);
    }
}
