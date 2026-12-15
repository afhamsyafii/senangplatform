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
        Schema::create('solution_features', function (Blueprint $table) {
            $table->id();

            $table->foreignId('solution_id')
                ->constrained('solutions')
                ->cascadeOnDelete();

            $table->string('feature_name')->index();
            $table->longText('feature_description')->nullable();
            $table->string('icon_text')->nullable();
            $table->string('icon_path')->nullable();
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
        Schema::dropIfExists('solution_features');
    }
};
