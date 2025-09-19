<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use Faker\Factory as Faker;

use App\Models\User;
use App\Models\Post;
use App\Enums\UserRole;
use App\Enums\ProfileStatus;

class DevUsersAndPostsSeeder extends Seeder
{
    protected function nextEmpNumber(): string
    {
        // Increments sequences.vis_number (starts from 19 -> first = 20)
        return DB::transaction(function () {
            $row = DB::table('sequences')->where('name', 'vis_number')->lockForUpdate()->first();

            if (!$row) {
                DB::table('sequences')->insert([
                    'name'       => 'vis_number',
                    'value'      => 19,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $val = 20;
            } else {
                $val = (int) $row->value + 1;
                DB::table('sequences')->where('name', 'vis_number')->update([
                    'value'      => $val,
                    'updated_at' => now(),
                ]);
            }

            return (string) $val;
        });
    }

    protected function uniqueUsername(string $base): string
    {
        $base = strtolower(preg_replace('/[^a-z0-9]+/i', '', $base));
        if ($base === '') $base = 'user';
        $username = $base;
        $i = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $i;
            $i++;
        }
        return $username;
    }

    public function run(): void
    {
        $faker = Faker::create('en_US');

        $makeUser = function (array $attrs): User {
            return User::create($attrs);
        };

        $createWithPosts = function (User $user) use ($faker) {
            // لكل مستخدم 3 بوستات
            for ($i = 1; $i <= 1; $i++) {
                Post::create([
                    'user_id' => $user->id,
                    'title'   => $faker->sentence(5),
                    'body'    => $faker->paragraphs(3, true),
                ]);
            }
        };

        $this->command?->info('Seeding 2 Admins, 12 Managers, 20 Users (each with 3 posts)...');

        // -------------------------
        // 2 Admin
        // -------------------------
        for ($i = 1; $i <= 1; $i++) {
            $name = "Admin {$i}";
            $user = $makeUser([
                'name'           => $name,
                'vis_number'     => $this->nextEmpNumber(),
                'profile_pic'    => null,
                'email'          => "admin{$i}@example.com",
                'email_verified_at' => now(),
                'username'       => "admin{$i}",
                'phone'          => $faker->boolean(70) ? '+9627' . $faker->numerify('########') : null,
                'password'       => Hash::make('password'), // غيّرها بعدين
                'role'           => UserRole::Admin->value,
                'profile_status' => ProfileStatus::Active->value,
                'remember_token' => Str::random(10),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            $createWithPosts($user);
        }

        // -------------------------
        // 12 Manager
        // -------------------------
        for ($i = 1; $i <= 2; $i++) {
            $name = $faker->name();
            $user = $makeUser([
                'name'           => $name,
                'vis_number'     => $this->nextEmpNumber(),
                'profile_pic'    => null,
                'email'          => $faker->unique()->safeEmail(),
                'email_verified_at' => now(),
                'username'       => $this->uniqueUsername($faker->userName()),
                'phone'          => $faker->boolean(60) ? '+9627' . $faker->numerify('########') : null,
                'password'       => Hash::make('password'),
                'role'           => UserRole::Manager->value,
                'profile_status' => ProfileStatus::Active->value,
                'remember_token' => Str::random(10),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            $createWithPosts($user);
        }

        // -------------------------
        // 20 User
        // -------------------------
        for ($i = 1; $i <= 3; $i++) {
            $name = $faker->name();
            $user = $makeUser([
                'name'           => $name,
                'vis_number'     => $this->nextEmpNumber(),
                'profile_pic'    => null,
                'email'          => $faker->unique()->safeEmail(),
                'email_verified_at' => now(),
                'username'       => $this->uniqueUsername($faker->userName()),
                'phone'          => $faker->boolean(50) ? '+9627' . $faker->numerify('########') : null,
                'password'       => Hash::make('password'),
                'role'           => UserRole::User->value,
                'profile_status' => ProfileStatus::Active->value,
                'remember_token' => Str::random(10),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            $createWithPosts($user);
        }

        $this->command?->info('Seeding done.');
    }
}
