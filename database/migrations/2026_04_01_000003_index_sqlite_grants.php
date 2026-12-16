<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite does not supply the referencing index that InnoDB creates.
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            Schema::table('identity_sessions', fn (Blueprint $t) => $t->index(['user_id', 'version', 'seen'], 'active_grants'));
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            Schema::table('identity_sessions', fn (Blueprint $t) => $t->dropIndex('active_grants'));
        }
    }
};
