<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('deletion_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('subject_type'); // App\Models\User
            $table->unsignedBigInteger('subject_id');

            $table->enum('status', ['pending','approved','rejected'])->default('pending')->index();
            $table->text('reason')->nullable();
            $table->string('message')->nullable();
            $table->json('meta')->nullable();

            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();

            $table->timestamps();

            // لا يوجد أكثر من طلب pending لنفس العنصر
            $table->unique(['subject_type','subject_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deletion_requests');
    }
};
