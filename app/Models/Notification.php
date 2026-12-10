<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'related_story_id',
        'related_chapter_id',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    // Notification belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Notification may relate to a story
    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class, 'related_story_id');
    }

    // Notification may relate to a chapter
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class, 'related_chapter_id');
    }
}
