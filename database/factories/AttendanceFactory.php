<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'device_sn' => fake()->unique()->word(),
            'user_id' => \App\Models\User::factory(),
            'biometric_id' => (string) fake()->numberBetween(1000, 9999),
            'timestamp' => now(),
            'status' => fake()->randomElement([0, 1]),
            'type' => 0,
            'verified' => 1,
        ];
    }
}
