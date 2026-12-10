<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoryRating extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'story_id',
        'rating',
        'review',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // Rating belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Rating belongs to a story
    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }
}
