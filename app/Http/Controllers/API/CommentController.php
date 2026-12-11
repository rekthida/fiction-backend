<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    /**
     * Get active comments for a chapter.
     * Includes nested replies.
     */
    public function index($chapterId)
    {
        $chapter = Chapter::find($chapterId);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        $comments = Comment::with([
            'user:id,name',
            'replies' => function ($query) {
                $query->where('status', 'active')
                    ->with('user:id,name')
                    ->latest();
            },
        ])
            ->where('chapter_id', $chapterId)
            ->whereNull('parent_id')
            ->where('status', 'active')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Comments retrieved successfully.',
            'data' => $comments,
        ]);
    }

    /**
     * Create a comment or reply.
     */
    public function store(Request $request, $chapterId)
    {
        $request->validate([
            'content' => 'required|string|max:5000',
            'parent_id' => 'nullable|integer|exists:comments,id',
        ]);

        $chapter = Chapter::find($chapterId);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        // Validate parent comment
        if ($request->filled('parent_id')) {
            $parent = Comment::find($request->parent_id);

            if (
                !$parent ||
                $parent->chapter_id != $chapterId ||
                $parent->status !== 'active'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid parent comment.',
                ], 422);
            }
        }

        $comment = Comment::create([
            'user_id' => $request->user()->id,
            'chapter_id' => $chapterId,
            'parent_id' => $request->parent_id,
            'content' => $request->content,
            'status' => 'active',
        ]);

        return response()->json([
            'success' => true,
            'message' => $request->filled('parent_id')
                ? 'Reply added successfully.'
                : 'Comment added successfully.',
            'data' => $comment->load('user:id,name'),
        ], 201);
    }

    /**
     * Get comments created by the authenticated user.
     */
    public function myComments(Request $request)
    {
        $comments = Comment::with([
            'chapter:id,title',
            'parent:id,content',
        ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Your comments retrieved successfully.',
            'data' => $comments,
        ]);
    }

    /**
     * Update your own comment.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json([
                'success' => false,
                'message' => 'Comment not found.',
            ], 404);
        }

        if ($comment->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot edit another user\'s comment.',
            ], 403);
        }

        if ($comment->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'This comment cannot be edited.',
            ], 422);
        }

        $comment->update([
            'content' => $request->content,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment updated successfully.',
            'data' => $comment->fresh()->load('user:id,name'),
        ]);
    }

    /**
     * Remove your own comment.
     * Uses status instead of permanently deleting it.
     */
    public function destroy(Request $request, $id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json([
                'success' => false,
                'message' => 'Comment not found.',
            ], 404);
        }

        if ($comment->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot remove another user\'s comment.',
            ], 403);
        }

        $comment->update([
            'status' => 'removed',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment removed successfully.',
        ]);
    }

    /**
     * Admin: Get all comments.
     */
    public function adminIndex(Request $request)
    {
        $query = Comment::with([
            'user:id,name',
            'chapter:id,title',
        ])->latest();

        if ($request->filled('status')) {
            $request->validate([
                'status' => [
                    Rule::in(['active', 'hidden', 'removed']),
                ],
            ]);

            $query->where('status', $request->status);
        }

        $comments = $query->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'All comments retrieved successfully.',
            'data' => $comments,
        ]);
    }

    /**
     * Admin: Update comment status.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => [
                'required',
                Rule::in(['active', 'hidden', 'removed']),
            ],
        ]);

        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json([
                'success' => false,
                'message' => 'Comment not found.',
            ], 404);
        }

        $comment->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment status updated successfully.',
            'data' => $comment,
        ]);
    }
}
