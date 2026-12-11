<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ContentReview;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContentReviewController extends Controller
{
    /**
     * Admin: Get all content reviews.
     */
    public function index(Request $request)
    {
        $request->validate([
            'status' => [
                'nullable',
                Rule::in(['approved', 'rejected']),
            ],
        ]);

        $query = ContentReview::with([
            'story:id,user_id,title,cover_image',
            'admin:id,name',
        ])->latest('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reviews = $query->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Content reviews retrieved successfully.',
            'data' => $reviews,
        ]);
    }

    /**
     * Admin: Review a story.
     */
    public function store(Request $request, $storyId)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
            'rejection_reason' => [
                'nullable',
                'required_if:status,rejected',
                'string',
                'max:5000',
            ],
            'admin_note' => 'nullable|string|max:5000',
        ]);

        $story = Story::find($storyId);

        if (!$story) {
            return response()->json([
                'success' => false,
                'message' => 'Story not found.',
            ], 404);
        }

        $review = ContentReview::create([
            'story_id' => $story->id,
            'admin_id' => $request->user()->id,
            'status' => $validated['status'],
            'rejection_reason' => $validated['status'] === 'rejected'
                ? $validated['rejection_reason']
                : null,
            'admin_note' => $validated['admin_note'] ?? null,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => $validated['status'] === 'approved'
                ? 'Story approved successfully.'
                : 'Story rejected successfully.',
            'data' => $review->load([
                'story:id,title',
                'admin:id,name',
            ]),
        ], 201);
    }

    /**
     * Admin: View a specific review.
     */
    public function show($id)
    {
        $review = ContentReview::with([
            'story:id,user_id,title,cover_image',
            'admin:id,name',
        ])->find($id);

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Content review not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Content review retrieved successfully.',
            'data' => $review,
        ]);
    }

    /**
     * User: View reviews of their own stories.
     */
    public function myReviews(Request $request)
    {
        $reviews = ContentReview::with([
            'story:id,user_id,title,cover_image',
            'admin:id,name',
        ])
            ->whereHas('story', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->select([
                'id',
                'story_id',
                'admin_id',
                'status',
                'rejection_reason',
                'reviewed_at',
                'created_at',
            ])
            ->latest('created_at')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Your story reviews retrieved successfully.',
            'data' => $reviews,
        ]);
    }

    /**
     * User: View a review of their own story.
     */
    public function myReviewDetail(Request $request, $id)
    {
        $review = ContentReview::with([
            'story:id,user_id,title,cover_image',
            'admin:id,name',
        ])
            ->whereHas('story', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->select([
                'id',
                'story_id',
                'admin_id',
                'status',
                'rejection_reason',
                'reviewed_at',
                'created_at',
            ])
            ->find($id);

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Content review not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Content review retrieved successfully.',
            'data' => $review,
        ]);
    }
}
