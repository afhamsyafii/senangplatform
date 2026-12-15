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
        Schema::create('video_categories', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            // Example: Getting Started, Tutorial, Advanced, Demo

            $table->string('slug')->unique();

            $table->text('description')->nullable();

            $table->timestamps();
        });

        // The child migration predates this parent in deployed ledgers.
        Schema::table('solution_videos', function (Blueprint $table) {
            $table->foreign('category_id')->references('id')->on('video_categories')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('solution_videos', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        Schema::dropIfExists('video_categories');
    }
};
