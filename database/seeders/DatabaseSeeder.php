<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\ProfileStatus;
use App\Enums\UserRole;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'aahmadzalloum@gmail.com'],
            [
                'name'           => 'Ahmad Zalloum',
                'username'       => 'root',
                'phone'          => '0796427505',
                'password'       => 'password', // will be hashed by cast
                'role'           => UserRole::SuperAdmin,
                'profile_status' => ProfileStatus::Active,
                'profile_pic'    => null,]
        );

//        $this->call([
//            DevUsersAndPostsSeeder::class,
//        ]);


//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);
    }
}
