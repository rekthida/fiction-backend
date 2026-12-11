<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoryController extends Controller
{
    // ==========================================
    // 1. GET USER'S STORIES
    // GET /api/user/stories
    // ==========================================

    public function index(Request $request)
    {
        $query = Story::with('category')
            ->where('user_id', auth()->id());

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'ILIKE', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $stories = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Your stories retrieved successfully.',
            'data' => $stories,
        ], 200);
    }

    // ==========================================
    // 2. CREATE STORY
    // POST /api/user/stories
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:50',
        ]);

        $slug = Str::slug($validated['title']);

        // Generate unique slug
        $baseSlug = $slug;
        $counter = 1;

        while (Story::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $story = Story::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'cover_image' => $validated['cover_image'] ?? null,
            'language' => $validated['language'] ?? 'English',
            'status' => 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Story created successfully.',
            'data' => $story->load('category'),
        ], 201);
    }

    // ==========================================
    // 3. GET STORY DETAILS
    // GET /api/user/stories/{story}
    // ==========================================

    public function show(Story $story)
    {
        // Users can only view their own stories
        if ($story->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this story.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Story retrieved successfully.',
            'data' => $story->load('category', 'user'),
        ], 200);
    }

    // ==========================================
    // 4. UPDATE STORY
    // PUT /api/user/stories/{story}
    // ==========================================

    public function update(Request $request, Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this story.',
            ], 403);
        }

        // Prevent editing while the story is pending or published
        if (in_array($story->status, ['pending', 'published'])) {
            return response()->json([
                'success' => false,
                'message' => 'This story cannot be edited in its current status.',
            ], 422);
        }

        $validated = $request->validate([
            'category_id' => 'sometimes|nullable|exists:categories,id',
            'title' => 'sometimes|required|string|max:200',
            'description' => 'sometimes|nullable|string',
            'cover_image' => 'sometimes|nullable|string|max:255',
            'language' => 'sometimes|required|string|max:50',
        ]);

        // Update slug when title changes
        if (isset($validated['title'])) {
            $slug = Str::slug($validated['title']);
            $baseSlug = $slug;
            $counter = 1;

            while (
                Story::where('slug', $slug)
                ->where('id', '!=', $story->id)
                ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $validated['slug'] = $slug;
        }

        $story->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Story updated successfully.',
            'data' => $story->fresh()->load('category'),
        ], 200);
    }

    // ==========================================
    // 5. DELETE STORY
    // DELETE /api/user/stories/{story}
    // ==========================================

    public function destroy(Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to delete this story.',
            ], 403);
        }

        if ($story->status === 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Published stories cannot be deleted here.',
            ], 422);
        }

        $story->delete();

        return response()->json([
            'success' => true,
            'message' => 'Story deleted successfully.',
        ], 200);
    }

    // ==========================================
    // 6. SUBMIT STORY FOR ADMIN REVIEW
    // POST /api/user/stories/{story}/submit
    // ==========================================

    public function submit(Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to submit this story.',
            ], 403);
        }

        if (!in_array($story->status, ['draft', 'rejected'])) {
            return response()->json([
                'success' => false,
                'message' => 'This story cannot be submitted in its current status.',
            ], 422);
        }

        $story->update([
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Story submitted for admin review successfully.',
            'data' => $story->fresh(),
        ], 200);
    }


    // ==========================================
    // ADMIN METHODS
    // ==========================================

    // ==========================================
    // 7. GET ALL STORIES
    // GET /api/admin/stories
    // ==========================================

    public function adminIndex(Request $request)
    {
        $query = Story::with(['user', 'category']);

        if ($request->filled('search')) {
            $query->where('title', 'ILIKE', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $stories = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'All stories retrieved successfully.',
            'data' => $stories,
        ], 200);
    }

    // ==========================================
    // 8. GET STORY DETAILS (ADMIN)
    // GET /api/admin/stories/{story}
    // ==========================================

    public function adminShow(Story $story)
    {
        return response()->json([
            'success' => true,
            'message' => 'Story retrieved successfully.',
            'data' => $story->load('user', 'category'),
        ], 200);
    }

    // ==========================================
    // 9. APPROVE STORY
    // PATCH /api/admin/stories/{story}/approve
    // ==========================================

    public function approve(Story $story)
    {
        if ($story->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending stories can be approved.',
            ], 422);
        }

        $story->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Story approved and published successfully.',
            'data' => $story->fresh()->load('user', 'category'),
        ], 200);
    }

    // ==========================================
    // 10. REJECT STORY
    // PATCH /api/admin/stories/{story}/reject
    // ==========================================

    public function reject(Request $request, Story $story)
    {
        if ($story->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending stories can be rejected.',
            ], 422);
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $story->update([
            'status' => 'rejected',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Story rejected successfully.',
            'data' => [
                'story' => $story->fresh()->load('user', 'category'),
                'reason' => $validated['reason'],
            ],
        ], 200);
    }

    // ==========================================
    // 11. DELETE STORY (ADMIN)
    // DELETE /api/admin/stories/{story}
    // ==========================================

    public function adminDestroy(Story $story)
    {
        $story->delete();

        return response()->json([
            'success' => true,
            'message' => 'Story deleted successfully.',
        ], 200);
    }
}
