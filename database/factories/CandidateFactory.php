<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Candidate>
 */
class CandidateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '08'.fake()->numerify('##########'),
            'address' => fake()->optional(0.7)->address(),
            'last_education' => fake()->randomElement(['s1', 's2', 's3', 'd3']),
            'education_major' => fake()->optional(0.8)->word(),
            'education_institution' => fake()->optional(0.8)->company(),
            'graduation_year' => fake()->numberBetween(2015, 2025),
            'gpa' => fake()->optional(0.7)->randomFloat(2, 2.5, 4),
            'years_of_experience' => fake()->optional(0.7)->numberBetween(0, 15),
            'experience_summary' => fake()->optional(0.6)->paragraph(),
            'skills' => fake()->optional(0.7)->sentence(),
            'current_employment_status' => fake()->randomElement(['employed', 'unemployed', 'freelance']),
            'created_by' => User::factory(),
            'registered_at' => now(),
        ];
    }
}
