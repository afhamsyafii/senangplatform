<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Independent snapshots like actor and target. No cascade from the personal library.
        Schema::table('identity_events', function (Blueprint $table) {
            $table->unsignedBigInteger('solution_id')->nullable();
            $table->unsignedBigInteger('version_id')->nullable();
        });
        Schema::table('registry_actions', function (Blueprint $table) {
            $table->index(['version_id', 'action', 'actor'], 'registry_evidence');
        });
    }

    public function down(): void
    {
        Schema::table('registry_actions', function (Blueprint $table) {
            $table->dropIndex('registry_evidence');
        });
        Schema::table('identity_events', function (Blueprint $table) {
            $table->dropColumn(['solution_id', 'version_id']);
        });
    }
};
