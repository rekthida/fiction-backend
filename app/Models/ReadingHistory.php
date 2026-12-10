<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'chapter_id',
        'last_page',
        'progress',
        'last_read_at',
    ];

    protected $casts = [
        'progress' => 'decimal:2',
        'last_page' => 'integer',
        'last_read_at' => 'datetime',
    ];

    // Reading history belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Reading history belongs to a chapter
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }
}
