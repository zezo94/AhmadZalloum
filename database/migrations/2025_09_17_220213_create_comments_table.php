<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('comments')) {
            Schema::create('comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('post_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->text('body');
                $table->softDeletes();
                $table->timestamps();
                $table->index(['created_at']);
            });
        } else {
            Schema::table('comments', function (Blueprint $table) {
                if (! Schema::hasColumn('comments', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('posts');
    }
};
