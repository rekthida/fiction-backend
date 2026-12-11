<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    // USER: Get active banners
    public function index()
    {
        $banners = Banner::with('story:id,title,slug,cover_image')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Banners retrieved successfully.',
            'data' => $banners,
        ]);
    }

    // USER: Get one active banner
    public function show($id)
    {
        $banner = Banner::with('story:id,title,slug,cover_image')
            ->where('is_active', true)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Banner retrieved successfully.',
            'data' => $banner,
        ]);
    }

    // ADMIN: Get all banners
    public function adminIndex()
    {
        $banners = Banner::with('story:id,title,slug')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'All banners retrieved successfully.',
            'data' => $banners,
        ]);
    }

    // ADMIN: Create banner
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'story_id' => 'nullable|exists:stories,id',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('banners', 'public');
        }

        $banner = Banner::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Banner created successfully.',
            'data' => $banner,
        ], 201);
    }

    // ADMIN: Get one banner
    public function adminShow($id)
    {
        $banner = Banner::with('story:id,title,slug')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Banner retrieved successfully.',
            'data' => $banner,
        ]);
    }

    // ADMIN: Update banner
    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|nullable|string|max:255',
            'description' => 'sometimes|nullable|string',
            'image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'story_id' => 'sometimes|nullable|exists:stories,id',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            // Delete the previous image
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }

            $validated['image'] = $request->file('image')
                ->store('banners', 'public');
        }

        $banner->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Banner updated successfully.',
            'data' => $banner->fresh(),
        ]);
    }

    // ADMIN: Delete banner
    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Banner deleted successfully.',
        ]);
    }
}
