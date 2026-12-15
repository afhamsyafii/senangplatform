<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('solution_videos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('solution_id')
                ->constrained('solutions')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('video_categories')
                ->cascadeOnDelete();

            $table->string('title');

            $table->text('description')->nullable();

            $table->enum('video_type', ['youtube', 'vimeo', 'upload']);

            $table->string('video_url');

            $table->string('thumbnail_path')->nullable();

            $table->integer('duration')->nullable(); // seconds

            $table->boolean('is_featured')->default(false);

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solution_videos');
    }
};
