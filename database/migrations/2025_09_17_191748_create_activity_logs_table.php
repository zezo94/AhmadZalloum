<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('session_id', 120)->nullable();
                $table->string('ip', 45)->nullable();
                $table->text('user_agent')->nullable();

                $table->string('method', 10)->nullable();
                $table->string('path', 2048)->nullable();
                $table->string('route_name', 255)->nullable();
                $table->unsignedSmallInteger('status')->nullable();
                $table->boolean('is_api')->default(false);

                $table->string('action', 64)->nullable(); // request, login, logout, registered, ...
                $table->string('subject_type', 255)->nullable();
                $table->unsignedBigInteger('subject_id')->nullable();
                $table->string('message', 1024)->nullable();
                $table->json('properties')->nullable();

                $table->string('referer', 2048)->nullable();
                $table->unsignedInteger('latency_ms')->nullable();
                $table->unsignedBigInteger('token_id')->nullable();
                $table->string('token_name', 255)->nullable();

                $table->softDeletes();
                $table->timestamps();

                $table->index(['created_at']);
                $table->index(['action','created_at']);
                $table->index(['is_api']);
            });
        } else {
            Schema::table('activity_logs', function (Blueprint $table) {
                if (! Schema::hasColumn('activity_logs','deleted_at'))  $table->softDeletes();
                if (! Schema::hasColumn('activity_logs','action'))      $table->string('action',64)->nullable();
                if (! Schema::hasColumn('activity_logs','properties'))  $table->json('properties')->nullable();
                if (! Schema::hasColumn('activity_logs','referer'))     $table->string('referer',2048)->nullable();
                if (! Schema::hasColumn('activity_logs','latency_ms'))  $table->unsignedInteger('latency_ms')->nullable();
                if (! Schema::hasColumn('activity_logs','token_id'))    $table->unsignedBigInteger('token_id')->nullable();
                if (! Schema::hasColumn('activity_logs','token_name'))  $table->string('token_name',255)->nullable();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('activity_logs');
    }
};
