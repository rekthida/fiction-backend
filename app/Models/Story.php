<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Story extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'cover_image',
        'language',
        'status',
        'views',
        'published_at',
    ];

    protected $casts = [
        'views' => 'integer',
        'published_at' => 'datetime',
    ];

    // Story belongs to an author
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Story belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Story has many chapters
    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }

    // Story belongs to many genres
    public function genres()
    {
        return $this->belongsToMany(
            Genre::class,
            'story_genres'
        )->withTimestamps();
    }

    // Story has many bookmarks
    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }
    public function ratings(): HasMany
    {
        return $this->hasMany(StoryRating::class);
    }
    public function contentReviews(): HasMany
    {
        return $this->hasMany(ContentReview::class);
    }
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'related_story_id');
    }
    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class);
    }
}
