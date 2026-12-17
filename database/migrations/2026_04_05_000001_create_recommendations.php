<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_preferences', function (Blueprint $t) {
            $t->boolean('personalised')->default(true);
        });
        Schema::create('recommendation_rules', function (Blueprint $t) {
            $t->id();
            foreach (['interest', 'industry', 'featured'] as $weight) {
                $t->unsignedTinyInteger($weight);
            }
            $t->string('reason', 120);
            $t->foreignId('proposer')->nullable()->constrained('users')->restrictOnDelete();
            $t->timestamp('created_at');
            $t->foreignId('activator')->nullable()->constrained('users')->restrictOnDelete();
            $t->timestamp('activated_at')->nullable();
        });
        Schema::create('recommendation_state', function (Blueprint $t) {
            $t->string('scope', 16)->primary();
            $t->foreignId('rule_id')->constrained('recommendation_rules')->restrictOnDelete();
        });
        $rule = DB::table('recommendation_rules')->insertGetId(['interest' => 5, 'industry' => 3, 'featured' => 1, 'reason' => 'SP2-ODR-004', 'created_at' => now(), 'activated_at' => now()]);
        DB::table('recommendation_state')->insert(['scope' => 'hub', 'rule_id' => $rule]);

        Schema::create('recommendation_mappings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('solution_id')->constrained()->restrictOnDelete();
            $t->string('slug');
            $t->json('interests');
            $t->json('industries');
            $t->boolean('featured');
            $t->unsignedInteger('display_order');
            $t->boolean('retired');
            $t->foreignId('actor')->constrained('users')->restrictOnDelete();
            $t->timestamp('created_at');
            $t->index(['solution_id', 'id']);
        });
        Schema::create('recommendation_dismissals', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('solution_id')->constrained()->restrictOnDelete();
            $t->timestamp('dismissed_at');
            $t->primary(['user_id', 'solution_id']);
            $t->index(['user_id', 'dismissed_at', 'solution_id'], 'dismissed_order');
        });
    }

    public function down(): void
    {
        foreach (['dismissals', 'mappings', 'state', 'rules'] as $name) {
            Schema::dropIfExists('recommendation_'.$name);
        }
        Schema::table('member_preferences', fn (Blueprint $t) => $t->dropColumn('personalised'));
    }
};
