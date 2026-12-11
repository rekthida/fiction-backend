<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChapterImageController extends Controller
{
    // ==========================================
    // 1. GET ALL CHAPTER IMAGES
    // GET /api/chapters/{chapter}/images
    // ==========================================

    public function index($chapterId)
    {
        $chapter = Chapter::find($chapterId);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        $images = $chapter->chapterImages()
            ->orderBy('page_number')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Chapter images retrieved successfully.',
            'data' => $images,
        ]);
    }

    // ==========================================
    // 2. UPLOAD CHAPTER IMAGES
    // POST /api/chapters/{chapter}/images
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

        if ($chapter->content_type !== 'image') {
            return response()->json([
                'success' => false,
                'message' => 'This chapter does not support image content.',
            ], 422);
        }

        $validated = $request->validate([
            'images' => 'required|array|min:1',
            'images.*.image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'images.*.page_number' => 'required|integer|min:1',
        ]);

        $pageNumbers = array_column($validated['images'], 'page_number');

        if (count($pageNumbers) !== count(array_unique($pageNumbers))) {
            return response()->json([
                'success' => false,
                'message' => 'Duplicate page numbers are not allowed.',
            ], 422);
        }

        $existingPages = $chapter->chapterImages()
            ->whereIn('page_number', $pageNumbers)
            ->pluck('page_number')
            ->toArray();

        if (!empty($existingPages)) {
            return response()->json([
                'success' => false,
                'message' => 'Some page numbers already exist in this chapter.',
                'data' => $existingPages,
            ], 422);
        }

        $uploadedImages = [];

        try {
            foreach ($validated['images'] as $item) {
                $path = $item['image']->store(
                    'chapters/' . $chapter->id,
                    'public'
                );

                $uploadedImages[] = $chapter->chapterImages()->create([
                    'image_path' => $path,
                    'page_number' => $item['page_number'],
                ]);
            }
        } catch (\Throwable $e) {
            foreach ($uploadedImages as $uploadedImage) {
                Storage::disk('public')->delete($uploadedImage->image_path);
                $uploadedImage->delete();
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload chapter images.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Chapter images uploaded successfully.',
            'data' => $uploadedImages,
        ], 201);
    }

    // ==========================================
    // 3. UPDATE CHAPTER IMAGE
    // POST /api/chapters/{chapter}/images/{id}
    // ==========================================

    public function update(Request $request, $chapterId, $id)
    {
        $chapter = Chapter::find($chapterId);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        $chapterImage = $chapter->chapterImages()->find($id);

        if (!$chapterImage) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter image not found.',
            ], 404);
        }

        $validated = $request->validate([
            'image' => 'sometimes|image|mimes:jpg,jpeg,png,webp|max:5120',
            'page_number' => 'sometimes|required|integer|min:1',
        ]);

        if (isset($validated['page_number'])) {
            $exists = $chapter->chapterImages()
                ->where('page_number', $validated['page_number'])
                ->where('id', '!=', $chapterImage->id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'This page number already exists.',
                ], 422);
            }

            $chapterImage->page_number = $validated['page_number'];
        }

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store(
                'chapters/' . $chapter->id,
                'public'
            );

            Storage::disk('public')->delete($chapterImage->image_path);

            $chapterImage->image_path = $newPath;
        }

        $chapterImage->save();

        return response()->json([
            'success' => true,
            'message' => 'Chapter image updated successfully.',
            'data' => $chapterImage,
        ]);
    }

    // ==========================================
    // 4. DELETE CHAPTER IMAGE
    // DELETE /api/chapters/{chapter}/images/{id}
    // ==========================================

    public function destroy($chapterId, $id)
    {
        $chapter = Chapter::find($chapterId);

        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter not found.',
            ], 404);
        }

        $chapterImage = $chapter->chapterImages()->find($id);

        if (!$chapterImage) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter image not found.',
            ], 404);
        }

        Storage::disk('public')->delete($chapterImage->image_path);

        $chapterImage->delete();

        return response()->json([
            'success' => true,
            'message' => 'Chapter image deleted successfully.',
        ]);
    }
}
