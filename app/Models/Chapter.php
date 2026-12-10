<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'title',
        'chapter_number',
        'content_type',
        'status',
        'views',
        'published_at',
    ];

    protected $casts = [
        'chapter_number' => 'decimal:2',
        'views' => 'integer',
        'published_at' => 'datetime',
    ];

    // Chapter belongs to a story
    public function story()
    {
        return $this->belongsTo(Story::class);
    }

    // Chapter has one text content
    public function chapterText()
    {
        return $this->hasOne(ChapterText::class);
    }

    // Chapter has many images
    public function chapterImages()
    {
        return $this->hasMany(ChapterImage::class);
    }

    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class);
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'related_chapter_id');
    }
}
