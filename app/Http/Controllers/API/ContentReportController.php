<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ContentReport;
use App\Models\Story;
use App\Models\Chapter;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContentReportController extends Controller
{
    /**
     * Submit a content report.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'story_id' => 'nullable|integer|exists:stories,id',
            'chapter_id' => 'nullable|integer|exists:chapters,id',
            'comment_id' => 'nullable|integer|exists:comments,id',

            'reason' => 'required|string|max:100',
            'description' => 'nullable|string|max:5000',
        ]);

        // Exactly one content target is required.
        $targets = array_filter([
            $validated['story_id'] ?? null,
            $validated['chapter_id'] ?? null,
            $validated['comment_id'] ?? null,
        ], fn($value) => !is_null($value));

        if (count($targets) !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'You must report exactly one story, chapter, or comment.',
            ], 422);
        }

        // Ensure reported comment belongs to the reported chapter.
        if (!empty($validated['comment_id'])) {
            $comment = Comment::find($validated['comment_id']);

            if (
                !empty($validated['chapter_id']) &&
                $comment->chapter_id != $validated['chapter_id']
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'The comment does not belong to this chapter.',
                ], 422);
            }
        }

        $report = ContentReport::create([
            'reporter_id' => $request->user()->id,
            'story_id' => $validated['story_id'] ?? null,
            'chapter_id' => $validated['chapter_id'] ?? null,
            'comment_id' => $validated['comment_id'] ?? null,
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Report submitted successfully.',
            'data' => $report->load([
                'story:id,title',
                'chapter:id,title',
                'comment:id,content',
            ]),
        ], 201);
    }

    /**
     * Get reports submitted by the authenticated user.
     */
    public function myReports(Request $request)
    {
        $reports = ContentReport::with([
            'story:id,title',
            'chapter:id,title',
            'comment:id,content',
        ])
            ->where('reporter_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Your reports retrieved successfully.',
            'data' => $reports,
        ]);
    }

    /**
     * View one of your own reports.
     */
    public function showMyReport(Request $request, $id)
    {
        $report = ContentReport::with([
            'story:id,title',
            'chapter:id,title',
            'comment:id,content',
            'resolver:id,name',
        ])
            ->where('reporter_id', $request->user()->id)
            ->find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Report not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Report retrieved successfully.',
            'data' => $report,
        ]);
    }

    /**
     * Admin: Get all reports with optional status filtering.
     */
    public function adminIndex(Request $request)
    {
        $request->validate([
            'status' => [
                'nullable',
                Rule::in([
                    'pending',
                    'reviewing',
                    'resolved',
                    'rejected',
                ]),
            ],
        ]);

        $query = ContentReport::with([
            'reporter:id,name',
            'story:id,title',
            'chapter:id,title',
            'comment:id,content',
            'resolver:id,name',
        ])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Content reports retrieved successfully.',
            'data' => $reports,
        ]);
    }

    /**
     * Admin: View a single report.
     */
    public function show($id)
    {
        $report = ContentReport::with([
            'reporter:id,name,email',
            'story:id,title',
            'chapter:id,title',
            'comment:id,content',
            'resolver:id,name',
        ])->find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Report not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Report retrieved successfully.',
            'data' => $report,
        ]);
    }

    /**
     * Admin: Update report status and admin note.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'reviewing',
                    'resolved',
                    'rejected',
                ]),
            ],
            'admin_note' => 'nullable|string|max:5000',
        ]);

        $report = ContentReport::find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Report not found.',
            ], 404);
        }

        $isFinal = in_array($validated['status'], [
            'resolved',
            'rejected',
        ]);

        $report->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? null,
            'resolved_by' => $isFinal
                ? $request->user()->id
                : null,
            'resolved_at' => $isFinal
                ? now()
                : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Report status updated successfully.',
            'data' => $report->fresh()->load('resolver:id,name'),
        ]);
    }
}
