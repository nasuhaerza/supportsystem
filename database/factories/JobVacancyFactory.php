<?php

namespace Database\Factories;

use App\Enums\VacancyStatus;
use App\Models\Division;
use App\Models\JobVacancy;
use App\Models\ManpowerRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobVacancy>
 */
class JobVacancyFactory extends Factory
{
    protected static ?int $sequence = null;

    public function definition(): array
    {
        $year = now()->year;
        $seq = str_pad((string) (static::$sequence = (static::$sequence ?? 0) + 1), 4, '0', STR_PAD_LEFT);

        return [
            'vacancy_number' => "VAC-{$year}-{$seq}",
            'manpower_request_id' => ManpowerRequest::factory()->approved(),
            'division_id' => Division::factory(),
            'title' => 'Lowongan '.fake()->jobTitle(),
            'position_name' => fake()->jobTitle(),
            'job_category' => fake()->randomElement(['dosen', 'staff', 'other']),
            'employment_type' => fake()->randomElement(['full_time', 'contract', 'part_time']),
            'quantity' => fake()->numberBetween(1, 3),
            'work_location' => fake()->optional(0.7)->city(),
            'description' => fake()->optional(0.7)->paragraph(),
            'requirements_summary' => fake()->optional(0.6)->paragraph(),
            'required_education_level' => fake()->randomElement(['s1', 's2', 's3']),
            'required_experience_years' => fake()->optional(0.6)->numberBetween(0, 5),
            'required_skills' => fake()->optional(0.7)->sentence(),
            'status' => VacancyStatus::Draft,
            'created_by' => User::factory(),
            'open_date' => now()->toDateString(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => VacancyStatus::Draft]);
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => VacancyStatus::Published,
            'published_at' => now(),
            'open_date' => now()->toDateString(),
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn () => [
            'status' => VacancyStatus::Closed,
            'published_at' => now()->subDays(30),
            'closed_at' => now(),
            'open_date' => now()->subDays(30)->toDateString(),
            'close_date' => now()->toDateString(),
        ]);
    }
}
