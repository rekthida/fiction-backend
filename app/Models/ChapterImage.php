<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ChapterImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapter_id',
        'image_path',
        'page_number',
    ];

    protected $casts = [
        'page_number' => 'integer',
    ];

    // Image belongs to a chapter
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }
}