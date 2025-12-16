<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'username'   => $this->faker->unique()->userName(),
            'name'       => $this->faker->name(),
            'email'      => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'   => Hash::make('password'),  // default factory password
            'google_id'  => $this->faker->uuid(),
            'avatar'     => $this->faker->imageUrl(150, 150, 'people'),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Create a user with a Google ID.
     */
    public function withGoogle(): static
    {
        return $this->state(fn () => [
            'google_id' => $this->faker->uuid(),
            'avatar'    => $this->faker->imageUrl(150, 150, 'people'),
        ]);
    }
}
