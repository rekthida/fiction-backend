<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    /**
     * Follow an author.
     */
    public function store(Request $request, $authorId)
    {
        $follower = $request->user();

        $author = User::find($authorId);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Author not found.',
            ], 404);
        }

        // Prevent following yourself
        if ($follower->id == $author->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot follow yourself.',
            ], 422);
        }

        // Prevent duplicate follows
        $follow = Follow::firstOrCreate([
            'follower_id' => $follower->id,
            'author_id' => $author->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => $follow->wasRecentlyCreated
                ? 'Author followed successfully.'
                : 'You are already following this author.',
            'data' => $follow,
        ], $follow->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Unfollow an author.
     */
    public function destroy(Request $request, $authorId)
    {
        $follow = Follow::where('follower_id', $request->user()->id)
            ->where('author_id', $authorId)
            ->first();

        if (!$follow) {
            return response()->json([
                'success' => false,
                'message' => 'You are not following this author.',
            ], 404);
        }

        $follow->delete();

        return response()->json([
            'success' => true,
            'message' => 'Author unfollowed successfully.',
        ]);
    }

    /**
     * Get authors followed by the authenticated user.
     */
    public function following(Request $request)
    {
        $following = User::whereHas('followers', function ($query) use ($request) {
            $query->where('follower_id', $request->user()->id);
        })->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Following list retrieved successfully.',
            'data' => $following,
        ]);
    }

    /**
     * Get followers of the authenticated user.
     */
    public function followers(Request $request)
    {
        $followers = User::whereHas('following', function ($query) use ($request) {
            $query->where('author_id', $request->user()->id);
        })->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Followers list retrieved successfully.',
            'data' => $followers,
        ]);
    }

    /**
     * Check whether the authenticated user follows an author.
     */
    public function check(Request $request, $authorId)
    {
        $isFollowing = Follow::where('follower_id', $request->user()->id)
            ->where('author_id', $authorId)
            ->exists();

        return response()->json([
            'success' => true,
            'data' => [
                'is_following' => $isFollowing,
            ],
        ]);
    }
}