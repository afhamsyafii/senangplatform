<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destination_versions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('solution_id')->constrained()->restrictOnDelete();
            $t->foreignId('proposer')->constrained('users')->restrictOnDelete();
            $t->string('slug');
            $t->string('provider', 120)->nullable();
            $t->string('access', 24)->nullable();
            $t->text('proposal');
            $t->timestamp('submitted_at');
            $t->string('status', 20)->default('pending');
            $t->foreignId('reviewer')->nullable()->constrained('users')->restrictOnDelete();
            $t->timestamp('reviewed_at')->nullable();
            $t->string('seal', 64)->nullable();
            $t->unique(['solution_id', 'id']);
        });
        Schema::create('registry_state', function (Blueprint $t) {
            $t->foreignId('solution_id')->primary()->constrained()->restrictOnDelete();
            $t->unsignedBigInteger('version_id')->nullable();
            $t->foreign(['solution_id', 'version_id'])->references(['solution_id', 'id'])->on('destination_versions')->restrictOnDelete();
            $t->string('availability', 20)->default('disabled');
        });
        Schema::create('registry_actions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('version_id')->constrained('destination_versions')->restrictOnDelete();
            $t->foreignId('actor')->constrained('users')->restrictOnDelete();
            $t->string('action', 24);
            $t->string('digest', 64);
            $t->timestamp('occurred_at');
        });
        Schema::create('user_applications', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('solution_id')->constrained()->restrictOnDelete();
            $t->primary(['user_id', 'solution_id']);
            $t->boolean('favourite')->default(false);
            $t->timestamp('saved_at');
            $t->index(['user_id', 'favourite', 'solution_id']);
        });
        Schema::create('launch_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->unsignedBigInteger('solution_id');
            $t->unsignedBigInteger('version_id');
            $t->foreign(['solution_id', 'version_id'])->references(['solution_id', 'id'])->on('destination_versions')->restrictOnDelete();
            $t->timestamp('issued_at');
            $t->index(['user_id', 'solution_id', 'issued_at']);
        });
    }

    public function down(): void
    {
        foreach (['launch_events', 'user_applications', 'registry_actions', 'registry_state', 'destination_versions'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
