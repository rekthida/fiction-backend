<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapter_texts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('chapter_id')
                ->unique()
                ->constrained('chapters')
                ->cascadeOnDelete();

            $table->longText('content');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapter_texts');
    }
};
