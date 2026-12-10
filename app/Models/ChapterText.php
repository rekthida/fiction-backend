<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChapterText extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapter_id',
        'content',
    ];

    // Chapter text belongs to one chapter
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }
}