<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Run under a write freeze. Refuse ambiguous identities before MySQL's implicit DDL commits.
        $keys = [];
        foreach (DB::table('users')->select('id', 'email')->orderBy('id')->cursor() as $row) {
            $key = hash('sha256', mb_strtolower(trim($row->email), 'UTF-8'));
            if (isset($keys[$key])) {
                throw new RuntimeException("Resolve email collision between IDs {$keys[$key]} and {$row->id} before migration.");
            }
            $keys[$key] = $row->id;
        }
        Schema::table('users', function (Blueprint $t) {
            $t->char('email_key', 64)->nullable()->unique();

            $t->unsignedBigInteger('auth_version')->default(1);
            $t->timestamp('suspended_at')->nullable();
            $t->timestamp('deletion_requested_at')->nullable();
            $t->string('terms_version')->nullable();
            $t->timestamp('accepted_at')->nullable();
            $t->text('totp_secret')->nullable();
            $t->bigInteger('last_step')->nullable();
            $t->json('recovery')->nullable();
            $t->string('pending_email')->nullable();
            $t->char('pending_digest', 64)->nullable();
        });
        foreach ($keys as $key => $id) {
            DB::table('users')->where('id', $id)->update(['email_key' => $key]);
        }
        Schema::table('users', fn (Blueprint $t) => $t->char('email_key', 64)->nullable(false)->change());
        // SQLite rebuilds the table for change(), dropping pre-existing CHECK clauses.
        Schema::table('users', fn (Blueprint $t) => $t->enum('role', ['member', 'editor', 'application-manager', 'support', 'security-admin', 'super-admin'])->default('member'));
        Schema::create('identity_sessions', function (Blueprint $t) {
            $t->uuid('reference')->primary();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('version');
            $t->boolean('mfa');
            $t->string('browser', 32);
            $t->bigInteger('seen');
        });
        Schema::create('identity_control', function (Blueprint $t) {
            $t->integer('id')->primary();
            $t->timestamp('bootstrapped_at')->nullable();
        });
        DB::table('identity_control')->insert(['id' => 1]);
        Schema::create('identity_events', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('actor')->nullable();
            $t->unsignedBigInteger('target')->nullable()->index();
            $t->string('event', 80);
            $t->string('outcome', 16);
            $t->timestamp('occurred_at');
        });
    }

    public function down(): void
    {
        foreach (['identity_events', 'identity_control', 'identity_sessions'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropUnique(['email_key']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['email_key', 'role', 'auth_version', 'suspended_at', 'deletion_requested_at', 'terms_version', 'accepted_at', 'totp_secret', 'last_step', 'recovery', 'pending_email', 'pending_digest']));
    }
};
