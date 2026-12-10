<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Follow extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'follower_id',
        'author_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // User who follows
    public function follower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    // Author being followed
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
