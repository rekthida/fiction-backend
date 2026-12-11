<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Get all notifications for authenticated user.
     */
    public function index(Request $request)
    {
        $notifications = Notification::with([
            'story:id,title,cover_image',
            'chapter:id,title',
        ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Notifications retrieved successfully.',
            'data' => $notifications,
        ]);
    }

    /**
     * Get unread notifications.
     */
    public function unread(Request $request)
    {
        $notifications = Notification::with([
            'story:id,title,cover_image',
            'chapter:id,title',
        ])
            ->where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Unread notifications retrieved successfully.',
            'data' => $notifications,
        ]);
    }

    /**
     * Get unread notification count.
     */
    public function unreadCount(Request $request)
    {
        $count = Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'unread_count' => $count,
            ],
        ]);
    }

    /**
     * View a single notification.
     */
    public function show(Request $request, $id)
    {
        $notification = Notification::with([
            'story:id,title,cover_image',
            'chapter:id,title',
        ])
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification retrieved successfully.',
            'data' => $notification,
        ]);
    }

    /**
     * Mark one notification as read.
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where(
            'user_id',
            $request->user()->id
        )->find($id);

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        $notification->update([
            'is_read' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
            'data' => $notification,
        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(Request $request)
    {
        $updated = Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
            'data' => [
                'updated_count' => $updated,
            ],
        ]);
    }

    /**
     * Delete one notification.
     */
    public function destroy(Request $request, $id)
    {
        $notification = Notification::where(
            'user_id',
            $request->user()->id
        )->find($id);

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted successfully.',
        ]);
    }

    /**
     * Delete all notifications.
     */
    public function destroyAll(Request $request)
    {
        $deleted = Notification::where(
            'user_id',
            $request->user()->id
        )->delete();

        return response()->json([
            'success' => true,
            'message' => 'All notifications deleted successfully.',
            'data' => [
                'deleted_count' => $deleted,
            ],
        ]);
    }
}
