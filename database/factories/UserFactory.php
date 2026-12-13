<?php

namespace Database\Factories;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $password = Hash::make('password');

        return [
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'pais' => fake()->country(),
            'provincia' => fake()->state(),
            'avatar' => 'default.png',
            'password' => $password,
            'password_confirmation' => $password,
            'remember_token' => Str::random(10),
        ];
    }
}
