<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class studentsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departments=config('departments');
        $departments=$departments(array_rand($departments));
        return [
            'name' => fake()->name(),
            'year' => fake()->numberBetween(1,4),
            'email' => fake()->unique()->safeEmail(),
            'dni' => fake()->unique()->numerify('########A'),

        ];
    }
}
