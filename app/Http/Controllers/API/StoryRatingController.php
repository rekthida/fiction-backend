<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Models\StoryRating;
use Illuminate\Http\Request;

class StoryRatingController extends Controller
{
    /**
     * Get all ratings for a story.
     */
    public function index($storyId)
    {
        $story = Story::find($storyId);

        if (!$story) {
            return response()->json([
                'success' => false,
                'message' => 'Story not found.',
            ], 404);
        }

        $ratings = StoryRating::with('user:id,name')
            ->where('story_id', $storyId)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Story ratings retrieved successfully.',
            'data' => $ratings,
        ]);
    }

    /**
     * Create a story rating.
     */
    public function store(Request $request, $storyId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:2000',
        ]);

        $story = Story::find($storyId);

        if (!$story) {
            return response()->json([
                'success' => false,
                'message' => 'Story not found.',
            ], 404);
        }

        $userId = $request->user()->id;

        // Prevent duplicate ratings
        $existingRating = StoryRating::where('user_id', $userId)
            ->where('story_id', $storyId)
            ->exists();

        if ($existingRating) {
            return response()->json([
                'success' => false,
                'message' => 'You have already rated this story. Please update your rating.',
            ], 409);
        }

        $rating = StoryRating::create([
            'user_id' => $userId,
            'story_id' => $storyId,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Story rated successfully.',
            'data' => $rating->load('user:id,name', 'story:id,title'),
        ], 201);
    }

    /**
     * Get the authenticated user's ratings.
     */
    public function myRatings(Request $request)
    {
        $ratings = StoryRating::with('story:id,title,cover_image')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Your ratings retrieved successfully.',
            'data' => $ratings,
        ]);
    }

    /**
     * Get a single rating.
     */
    public function show($id)
    {
        $rating = StoryRating::with([
            'user:id,name',
            'story:id,title,cover_image',
        ])->find($id);

        if (!$rating) {
            return response()->json([
                'success' => false,
                'message' => 'Rating not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rating retrieved successfully.',
            'data' => $rating,
        ]);
    }

    /**
     * Update a rating.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'rating' => 'sometimes|required|integer|min:1|max:5',
            'review' => 'sometimes|nullable|string|max:2000',
        ]);

        $rating = StoryRating::find($id);

        if (!$rating) {
            return response()->json([
                'success' => false,
                'message' => 'Rating not found.',
            ], 404);
        }

        // Users can update only their own ratings.
        // Admins can update any rating.
        if (
            $request->user()->role !== 'admin' &&
            $rating->user_id !== $request->user()->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this rating.',
            ], 403);
        }

        $rating->update($request->only([
            'rating',
            'review',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Rating updated successfully.',
            'data' => $rating->fresh()->load('user:id,name', 'story:id,title'),
        ]);
    }

    /**
     * Delete a rating.
     */
    public function destroy(Request $request, $id)
    {
        $rating = StoryRating::find($id);

        if (!$rating) {
            return response()->json([
                'success' => false,
                'message' => 'Rating not found.',
            ], 404);
        }

        // Users can delete only their own ratings.
        // Admins can delete any rating.
        if (
            $request->user()->role !== 'admin' &&
            $rating->user_id !== $request->user()->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to delete this rating.',
            ], 403);
        }

        $rating->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rating deleted successfully.',
        ]);
    }
}
