<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Genre belongs to many stories
    public function stories()
    {
        return $this->belongsToMany(
            Story::class,
            'story_genres'
        )->withTimestamps();
    }
}
