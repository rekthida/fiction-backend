<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Bookmark extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'story_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Bookmark belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Bookmark belongs to a story
    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }
}
