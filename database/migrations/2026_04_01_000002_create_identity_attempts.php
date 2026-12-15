<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('identity_attempts', function (Blueprint $table) {
            $table->char('bucket', 64)->primary();
            $table->unsignedInteger('used');
            $table->bigInteger('expires_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('identity_attempts');
    }
};
