<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title', 200);
                $table->text('body');
                $table->softDeletes();
                $table->timestamps();
                $table->index(['created_at']);
            });
        } else {
            // ✅ لو الجدول موجود: أضف أي أعمدة ناقصة فقط
            Schema::table('posts', function (Blueprint $table) {
                if (! Schema::hasColumn('posts', 'deleted_at')) {
                    $table->softDeletes();
                }
                if (! Schema::hasColumn('posts', 'title')) {
                    $table->string('title', 200);
                }
                if (! Schema::hasColumn('posts', 'body')) {
                    $table->text('body');
                }
                if (! Schema::hasColumn('posts', 'user_id')) {
                    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
