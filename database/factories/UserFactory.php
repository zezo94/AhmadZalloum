<?php

namespace Database\Factories;

use App\Enums\ProfileStatus;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'name'           => $name,
            'vis_number'     => 'EMP-'.fake()->unique()->numberBetween(1000, 999999),
            'profile_pic'    => null,
            'email'          => Str::lower(fake()->unique()->safeEmail()),
            'username'       => Str::lower(fake()->unique()->userName()),
            'phone'          => Str::lower(fake()->phoneNumber()),
            'password'       => 'password123', // will be hashed by cast
            'role'           => UserRole::User, // default user role
            'profile_status' => ProfileStatus::Active,
            'remember_token' => Str::random(10),
        ];
    }
}
