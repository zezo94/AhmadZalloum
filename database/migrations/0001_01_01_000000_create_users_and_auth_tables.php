<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Enums\UserRole;
use App\Enums\ProfileStatus;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | users (with phone + softDeletes)
        |--------------------------------------------------------------------------
        */
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('vis_number')->unique();     // يُملأ عبر sequence → يبدأ من 20
            $table->string('profile_pic')->nullable();

            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();

            $table->string('username')->unique();

            // NEW: optional phone
            $table->string('phone', 20)->nullable()->index();

            $table->string('password');

            // store as string; cast to PHP Enums in the model
            $table->string('role')->default(UserRole::User->value)->index();
            $table->string('profile_status')->default(ProfileStatus::Active->value)->index();

            $table->rememberToken();
            $table->softDeletes(); // <— لم نعد نحتاج Migration منفصل للـ soft deletes
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | password reset tokens + sessions (نفس المضمون القديم)
        |--------------------------------------------------------------------------
        */
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        /*
        |--------------------------------------------------------------------------
        | sequences (vis_number starts at 20)
        |--------------------------------------------------------------------------
        */
        Schema::create('sequences', function (Blueprint $table) {
            $table->string('name')->primary();
            $table->unsignedBigInteger('value')->default(19); // نبدأ من 19 → التالي 20
            $table->timestamps();
        });

        DB::table('sequences')->insert([
            'name'       => 'vis_number',
            'value'      => 19, // بحيث أول رقم يصدر=20
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('sequences');
    }
};
