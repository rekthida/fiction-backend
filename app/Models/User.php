<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
        'phone',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // User can have many stories
    public function stories()
    {
        return $this->hasMany(Story::class);
    }

    // User can bookmark many stories

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }
    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class);
    }
    // Users this user follows
    public function following(): HasMany
    {
        return $this->hasMany(Follow::class, 'follower_id');
    }

    // Users who follow this user
    public function followers(): HasMany
    {
        return $this->hasMany(Follow::class, 'author_id');
    }
    public function storyRatings(): HasMany
    {
        return $this->hasMany(StoryRating::class);
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
    // Reports submitted by this user
    public function submittedReports(): HasMany
    {
        return $this->hasMany(ContentReport::class, 'reporter_id');
    }

    // Reports resolved by this admin
    public function resolvedReports(): HasMany
    {
        return $this->hasMany(ContentReport::class, 'resolved_by');
    }
    public function contentReviews(): HasMany
    {
        return $this->hasMany(ContentReview::class, 'admin_id');
    }
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'admin_id');
    }
    public function adminActivityLogs(): HasMany
    {
        return $this->hasMany(AdminActivityLog::class, 'admin_id');
    }
    public function updatedSettings(): HasMany
    {
        return $this->hasMany(Setting::class, 'updated_by');
    }
}
