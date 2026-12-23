<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    public function withRole(int $roleId): static
    {
        Role::query()->updateOrCreate(
            ['role_id' => $roleId],
            ['role_name' => Role::NAMES[$roleId]]
        );

        return $this->state(fn (array $attributes): array => [
            'u_role' => $roleId,
        ]);
    }

    public function superAdmin(): static
    {
        return $this->withRole(Role::SUPER_ADMIN);
    }

    public function admin(): static
    {
        return $this->withRole(Role::ADMIN);
    }

    public function staff(): static
    {
        return $this->withRole(Role::STAFF);
    }

    public function technician(): static
    {
        return $this->withRole(Role::TECHNICIAN);
    }
}
