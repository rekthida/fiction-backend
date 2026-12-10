<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reporter_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('story_id')
                ->nullable()
                ->constrained('stories')
                ->nullOnDelete();

            $table->foreignId('chapter_id')
                ->nullable()
                ->constrained('chapters')
                ->nullOnDelete();

            $table->foreignId('comment_id')
                ->nullable()
                ->constrained('comments')
                ->nullOnDelete();

            $table->string('reason', 100);
            $table->text('description')->nullable();

            $table->enum('status', [
                'pending',
                'reviewing',
                'resolved',
                'rejected',
            ])->default('pending');

            $table->foreignId('resolved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('resolved_at')->nullable();
            $table->text('admin_note')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('reporter_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_reports');
    }
};
