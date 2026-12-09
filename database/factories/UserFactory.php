<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('Password123!'),
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
            'jabatan' => 'Staf Pengarsipan',
            'approved_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'jabatan' => 'Administrator Sistem',
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => User::STATUS_PENDING,
            'approved_at' => null,
            'approved_by' => null,
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn () => [
            'status' => User::STATUS_SUSPENDED,
        ]);
    }
}
