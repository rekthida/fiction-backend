<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('story_id')
                ->constrained('stories')
                ->cascadeOnDelete();

            $table->string('title', 200);

            $table->decimal('chapter_number', 8, 2);

            $table->enum('content_type', [
                'text',
                'image'
            ])->default('text');

            $table->enum('status', [
                'draft',
                'published',
                'scheduled'
            ])->default('draft');

            $table->unsignedBigInteger('views')->default(0);

            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            // Prevent duplicate chapter numbers within a story
            $table->unique(['story_id', 'chapter_number']);

            $table->index(['story_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
