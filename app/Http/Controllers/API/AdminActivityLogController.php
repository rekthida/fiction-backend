<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use Illuminate\Http\Request;

class AdminActivityLogController extends Controller
{
    // ADMIN: View all activity logs
    public function index(Request $request)
    {
        $validated = $request->validate([
            'admin_id' => 'sometimes|integer|exists:users,id',
            'module' => 'sometimes|string|max:100',
            'action' => 'sometimes|string|max:100',
            'from' => 'sometimes|date',
            'to' => 'sometimes|date|after_or_equal:from',
        ]);

        $query = AdminActivityLog::with('admin:id,name');

        if (!empty($validated['admin_id'])) {
            $query->where('admin_id', $validated['admin_id']);
        }

        if (!empty($validated['module'])) {
            $query->where('module', $validated['module']);
        }

        if (!empty($validated['action'])) {
            $query->where('action', $validated['action']);
        }

        if (!empty($validated['from'])) {
            $query->whereDate('created_at', '>=', $validated['from']);
        }

        if (!empty($validated['to'])) {
            $query->whereDate('created_at', '<=', $validated['to']);
        }

        $logs = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Admin activity logs retrieved successfully.',
            'data' => $logs,
        ]);
    }

    // ADMIN: View one activity log
    public function show($id)
    {
        $log = AdminActivityLog::with(['admin:id,name', 'target'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Activity log retrieved successfully.',
            'data' => $log,
        ]);
    }

    // ADMIN: View the authenticated admin's own activity
    public function myActivities(Request $request)
    {
        $logs = AdminActivityLog::with('admin:id,name')
            ->where('admin_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Your activity logs retrieved successfully.',
            'data' => $logs,
        ]);
    }
}
