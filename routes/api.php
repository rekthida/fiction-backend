
<?php

use App\Http\Controllers\API\AdminActivityLogController;
use App\Http\Controllers\API\AnnouncementController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BannerController;
use App\Http\Controllers\API\BookmarkController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ChapterController;
use App\Http\Controllers\API\ChapterImageController;
use App\Http\Controllers\API\ChapterTextController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\ContentReportController;
use App\Http\Controllers\API\ContentReviewController;
use App\Http\Controllers\API\FollowController;
use App\Http\Controllers\API\GenreController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\API\ReadingHistoryController;
use App\Http\Controllers\API\SettingController;
use App\Http\Controllers\API\StoryController;
use App\Http\Controllers\API\StoryGenreController;
use App\Http\Controllers\API\StoryRatingController;
use Illuminate\Support\Facades\Route;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/settings/public', [
    SettingController::class,
    'publicIndex'
]);


// ==========================================
// AUTHENTICATED ROUTES
// ==========================================

Route::middleware(['auth:sanctum', 'account.active'])->group(function () {

    // AUTH
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    //user
    Route::middleware('user')->prefix('user')->group(function () {

        // Categories
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/{category}', [CategoryController::class, 'show']);
        Route::get('/genres', [GenreController::class, 'index']);
        Route::get('/genres/{genre}', [GenreController::class, 'show']);
        Route::get('/stories', [StoryController::class, 'index']);
        Route::post('/stories', [StoryController::class, 'store']);
        Route::get('/stories/{story}', [StoryController::class, 'show']);
        Route::put('/stories/{story}', [StoryController::class, 'update']);
        Route::delete('/stories/{story}', [StoryController::class, 'destroy']);

        // Submit story for review
        Route::post('/stories/{story}/submit', [StoryController::class, 'submit']);

        // Story Genre
        Route::get('/stories/{story}/genres', [StoryGenreController::class, 'index']);
        Route::post('/stories/{story}/genres', [StoryGenreController::class, 'store']);
        Route::put('/stories/{story}/genres', [StoryGenreController::class, 'update']);
        Route::delete('/stories/{story}/genres/{genre}', [StoryGenreController::class, 'destroy']);


        // Genres
        Route::get('/genres', [GenreController::class, 'index']);
        Route::get('/genres/{genre}', [GenreController::class, 'show']);
        Route::get('/stories/{story}/chapters', [ChapterController::class, 'index']);
        Route::post('/stories/{story}/chapters', [ChapterController::class, 'store']);

        Route::get('/chapters/{id}', [ChapterController::class, 'show']);
        Route::put('/chapters/{id}', [ChapterController::class, 'update']);
        Route::delete('/chapters/{id}', [ChapterController::class, 'destroy']);

        Route::get('/chapters/{chapter}/text', [ChapterTextController::class, 'show']);
        Route::post('/chapters/{chapter}/text', [ChapterTextController::class, 'store']);
        Route::put('/chapters/{chapter}/text', [ChapterTextController::class, 'update']);
        Route::delete('/chapters/{chapter}/text', [ChapterTextController::class, 'destroy']);

        Route::get('/chapters/{chapter}/images', [ChapterImageController::class, 'index']);
        Route::post('/chapters/{chapter}/images', [ChapterImageController::class, 'store']);
        Route::post('/chapters/{chapter}/images/{id}', [ChapterImageController::class, 'update']);
        Route::delete('/chapters/{chapter}/images/{id}', [ChapterImageController::class, 'destroy']);

        Route::get('/bookmarks', [BookmarkController::class, 'index']);
        Route::post('/bookmarks', [BookmarkController::class, 'store']);
        Route::delete('/bookmarks/{storyId}', [BookmarkController::class, 'destroy']);
        Route::get('/bookmarks/check/{storyId}', [BookmarkController::class, 'check']);

        Route::get('/reading-histories', [ReadingHistoryController::class, 'index']);
        Route::post('/reading-histories', [ReadingHistoryController::class, 'store']);
        Route::get('/reading-histories/{id}', [ReadingHistoryController::class, 'show']);
        Route::delete('/reading-histories/{id}', [ReadingHistoryController::class, 'destroy']);
        Route::delete('/reading-histories', [ReadingHistoryController::class, 'clear']);

        Route::post('/authors/{authorId}/follow', [FollowController::class, 'store'])
            ->name('authors.follow');

        Route::delete('/authors/{authorId}/unfollow', [FollowController::class, 'destroy'])
            ->name('authors.unfollow');

        Route::get('/following', [FollowController::class, 'following'])
            ->name('following');

        Route::get('/followers', [FollowController::class, 'followers'])
            ->name('followers');

        Route::get('/authors/{authorId}/follow-check', [FollowController::class, 'check'])
            ->name('authors.follow-check');

        // Story ratings
        Route::get('/stories/{storyId}/ratings', [StoryRatingController::class, 'index']);
        Route::post('/stories/{storyId}/ratings', [StoryRatingController::class, 'store']);

        Route::get('/my-ratings', [StoryRatingController::class, 'myRatings']);

        Route::get('/ratings/{id}', [StoryRatingController::class, 'show']);
        Route::put('/ratings/{id}', [StoryRatingController::class, 'update']);
        Route::delete('/ratings/{id}', [StoryRatingController::class, 'destroy']);

        // View chapter comments
        Route::get('/chapters/{chapterId}/comments', [CommentController::class, 'index'])
            ->name('comments.index');

        // Create comment or reply
        Route::post('/chapters/{chapterId}/comments', [CommentController::class, 'store'])
            ->name('comments.store');

        // My comments
        Route::get('/my-comments', [CommentController::class, 'myComments'])
            ->name('comments.mine');

        // Update and remove own comments
        Route::put('/comments/{id}', [CommentController::class, 'update'])
            ->name('comments.update');

        Route::delete('/comments/{id}', [CommentController::class, 'destroy'])
            ->name('comments.destroy');
        // Submit report
        Route::post('/reports', [ContentReportController::class, 'store'])
            ->name('reports.store');

        // View own reports
        Route::get('/my-reports', [ContentReportController::class, 'myReports'])
            ->name('reports.mine');

        // View one of own reports
        Route::get('/my-reports/{id}', [ContentReportController::class, 'showMyReport'])
            ->name('reports.show');

        // View reviews of my stories
        Route::get('/my-story-reviews', [ContentReviewController::class, 'myReviews'])
            ->name('story-reviews.index');

        // View a specific review
        Route::get('/my-story-reviews/{id}', [ContentReviewController::class, 'myReviewDetail'])
            ->name('story-reviews.show');

        // View notification details
        Route::get('/notifications/{id}', [NotificationController::class, 'show'])
            ->name('notifications.show');

        // Mark one notification as read
        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        // Mark all as read
        Route::patch('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.mark-all-read');

        // Delete one notification
        Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])
            ->name('notifications.destroy');

        // Delete all notifications
        Route::delete('/notifications', [NotificationController::class, 'destroyAll'])
            ->name('notifications.destroy-all');

        // View active and published announcements
        Route::get('/announcements', [AnnouncementController::class, 'index']);

        // View announcement details
        Route::get('/announcements/{id}', [AnnouncementController::class, 'show']);

        Route::get('/banners', [BannerController::class, 'index']);
        Route::get('/banners/{id}', [BannerController::class, 'show']);
    });

    //Admin
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('genres', GenreController::class);
        Route::apiResource('genres', GenreController::class);
        Route::get('/stories', [StoryController::class, 'adminIndex']);
        Route::get('/stories/{story}', [StoryController::class, 'adminShow']);

        // Approve and reject
        Route::patch('/stories/{story}/approve', [StoryController::class, 'approve']);
        Route::patch('/stories/{story}/reject', [StoryController::class, 'reject']);

        // Delete story
        Route::delete('/stories/{story}', [StoryController::class, 'adminDestroy']);
        // Story Genre
        Route::get('/stories/{story}/genres', [StoryGenreController::class, 'index']);
        Route::post('/stories/{story}/genres', [StoryGenreController::class, 'store']);
        Route::put('/stories/{story}/genres', [StoryGenreController::class, 'update']);
        Route::delete('/stories/{story}/genres/{genre}', [StoryGenreController::class, 'destroy']);
        Route::get('/stories/{story}/chapters', [ChapterController::class, 'index']);
        Route::post('/stories/{story}/chapters', [ChapterController::class, 'store']);

        Route::get('/chapters/{id}', [ChapterController::class, 'show']);
        Route::put('/chapters/{id}', [ChapterController::class, 'update']);
        Route::delete('/chapters/{id}', [ChapterController::class, 'destroy']);

        Route::get('/chapters/{chapter}/text', [ChapterTextController::class, 'show']);
        Route::post('/chapters/{chapter}/text', [ChapterTextController::class, 'store']);
        Route::put('/chapters/{chapter}/text', [ChapterTextController::class, 'update']);
        Route::delete('/chapters/{chapter}/text', [ChapterTextController::class, 'destroy']);

        Route::get('/chapters/{chapter}/images', [ChapterImageController::class, 'index']);
        Route::post('/chapters/{chapter}/images', [ChapterImageController::class, 'store']);
        Route::post('/chapters/{chapter}/images/{id}', [ChapterImageController::class, 'update']);
        Route::delete('/chapters/{chapter}/images/{id}', [ChapterImageController::class, 'destroy']);

        Route::get('/bookmarks', [BookmarkController::class, 'adminIndex']);
        Route::get('/bookmarks/{id}', [BookmarkController::class, 'adminShow']);
        Route::delete('/bookmarks/{id}', [BookmarkController::class, 'adminDestroy']);

        Route::get('/reading-histories', [ReadingHistoryController::class, 'adminIndex']);
        Route::get('/reading-histories/{id}', [ReadingHistoryController::class, 'adminShow']);
        Route::delete('/reading-histories/{id}', [ReadingHistoryController::class, 'adminDestroy']);

        Route::post('/authors/{authorId}/follow', [FollowController::class, 'store'])
            ->name('authors.follow');

        Route::delete('/authors/{authorId}/unfollow', [FollowController::class, 'destroy'])
            ->name('authors.unfollow');

        Route::get('/following', [FollowController::class, 'following'])
            ->name('following');

        Route::get('/followers', [FollowController::class, 'followers'])
            ->name('followers');

        Route::get('/authors/{authorId}/follow-check', [FollowController::class, 'check'])
            ->name('authors.follow-check');


        // Story ratings management
        Route::get('/stories/{storyId}/ratings', [StoryRatingController::class, 'index']);

        Route::get('/ratings', function () {
            return response()->json([
                'success' => true,
                'data' => \App\Models\StoryRating::with([
                    'user:id,name',
                    'story:id,title',
                ])->latest()->paginate(10),
            ]);
        });

        Route::get('/ratings/{id}', [StoryRatingController::class, 'show']);
        Route::put('/ratings/{id}', [StoryRatingController::class, 'update']);
        Route::delete('/ratings/{id}', [StoryRatingController::class, 'destroy']);


        // View all comments
        Route::get('/comments', [CommentController::class, 'adminIndex'])
            ->name('comments.index');

        // View comments for a chapter
        Route::get('/chapters/{chapterId}/comments', [CommentController::class, 'index'])
            ->name('comments.chapter');

        // Update comment status
        Route::patch('/comments/{id}/status', [CommentController::class, 'updateStatus'])
            ->name('comments.status');


        // View all reports
        Route::get('/reports', [ContentReportController::class, 'adminIndex'])
            ->name('reports.index');

        // View one report
        Route::get('/reports/{id}', [ContentReportController::class, 'show'])
            ->name('reports.show');

        // Update report status
        Route::patch('/reports/{id}/status', [ContentReportController::class, 'updateStatus'])
            ->name('reports.status');

        // View all reviews
        Route::get('/content-reviews', [ContentReviewController::class, 'index'])
            ->name('content-reviews.index');

        // Review and approve/reject a story
        Route::post('/stories/{storyId}/review', [ContentReviewController::class, 'store'])
            ->name('stories.review');

        // View review details
        Route::get('/content-reviews/{id}', [ContentReviewController::class, 'show'])
            ->name('content-reviews.show');

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::get('/notifications/unread', [NotificationController::class, 'unread'])
            ->name('notifications.unread');

        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])
            ->name('notifications.unread-count');

        Route::get('/notifications/{id}', [NotificationController::class, 'show'])
            ->name('notifications.show');

        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        Route::patch('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.mark-all-read');

        Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])
            ->name('notifications.destroy');

        Route::delete('/notifications', [NotificationController::class, 'destroyAll'])
            ->name('notifications.destroy-all');

        // Manage announcements
        Route::get('/announcements', [AnnouncementController::class, 'adminIndex']);
        Route::post('/announcements', [AnnouncementController::class, 'store']);
        Route::get('/announcements/{id}', [AnnouncementController::class, 'adminShow']);
        Route::put('/announcements/{id}', [AnnouncementController::class, 'update']);
        Route::patch('/announcements/{id}', [AnnouncementController::class, 'update']);
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy']);

        Route::get('/banners', [BannerController::class, 'adminIndex']);
        Route::post('/banners', [BannerController::class, 'store']);
        Route::get('/banners/{id}', [BannerController::class, 'adminShow']);
        Route::put('/banners/{id}', [BannerController::class, 'update']);
        Route::patch('/banners/{id}', [BannerController::class, 'update']);
        Route::delete('/banners/{id}', [BannerController::class, 'destroy']);


        // View all admin activity logs
        Route::get('/activity-logs', [
            AdminActivityLogController::class,
            'index'
        ]);

        // View one activity log
        Route::get('/activity-logs/{id}', [
            AdminActivityLogController::class,
            'show'
        ]);

        // View authenticated admin's own activities
        Route::get('/my-activity-logs', [
            AdminActivityLogController::class,
            'myActivities'
        ]);
        // Get all settings
        Route::get('/settings', [SettingController::class, 'index']);

        // Get settings by group
        Route::get('/settings/group/{group}', [SettingController::class, 'group']);

        // Create setting
        Route::post('/settings', [SettingController::class, 'store']);

        // Create or update setting by key
        Route::put('/settings/key/{key}', [
            SettingController::class,
            'updateByKey'
        ]);

        // Get one setting
        Route::get('/settings/{id}', [SettingController::class, 'show']);

        // Update setting
        Route::put('/settings/{id}', [SettingController::class, 'update']);
        Route::patch('/settings/{id}', [SettingController::class, 'update']);

        // Delete setting
        Route::delete('/settings/{id}', [SettingController::class, 'destroy']);
    });
});
