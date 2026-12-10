<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'story_id',
        'chapter_id',
        'comment_id',
        'reason',
        'description',
        'status',
        'resolved_by',
        'resolved_at',
        'admin_note',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    // User who submitted the report
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    // Reported story
    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    // Reported chapter
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    // Reported comment
    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comment::class);
    }

    // Admin who resolved the report
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
