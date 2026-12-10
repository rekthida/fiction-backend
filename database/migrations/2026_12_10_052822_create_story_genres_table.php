<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_genres', function (Blueprint $table) {
            $table->id();

            $table->foreignId('story_id')
                ->constrained('stories')
                ->cascadeOnDelete();

            $table->foreignId('genre_id')
                ->constrained('genres')
                ->cascadeOnDelete();

            $table->timestamps();

            // Prevent duplicate genres for the same story
            $table->unique(['story_id', 'genre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_genres');
    }
};
