<?php

namespace Database\Factories;

use App\Enums\EducationLevel;
use App\Enums\EmploymentType;
use App\Enums\JobCategory;
use App\Enums\RequestStatus;
use App\Models\Division;
use App\Models\ManpowerRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ManpowerRequest>
 */
class ManpowerRequestFactory extends Factory
{
    protected static ?string $requestNumberSeed = null;

    public function definition(): array
    {
        $year = now()->year;
        $seq = str_pad((string) (static::$requestNumberSeed = (static::$requestNumberSeed ?? 0) + 1), 4, '0', STR_PAD_LEFT);

        return [
            'request_number' => "REQ-{$year}-{$seq}",
            'division_id' => Division::factory(),
            'requested_by' => User::factory(),
            'title' => 'Pengajuan '.fake()->jobTitle(),
            'position_name' => fake()->jobTitle(),
            'job_category' => fake()->randomElement(JobCategory::cases()),
            'employment_type' => fake()->randomElement(EmploymentType::cases()),
            'quantity' => fake()->numberBetween(1, 5),
            'work_location' => fake()->optional(0.7)->city(),
            'reason' => Str::repeat(fake()->sentence(8), 2),
            'job_description' => fake()->optional(0.6)->paragraph(),
            'required_education_level' => fake()->optional()->randomElement(EducationLevel::cases()),
            'required_experience_years' => fake()->optional(0.7)->numberBetween(0, 10),
            'required_skills' => fake()->optional(0.7)->sentence(),
            'estimated_salary' => fake()->optional(0.8)->randomFloat(2, 4000000, 20000000),
            'estimated_budget' => fake()->optional(0.8)->randomFloat(2, 10000000, 100000000),
            'target_start_date' => fake()->optional(0.7)->dateTimeBetween('+1 month', '+6 months'),
            'status' => RequestStatus::Draft,
            'current_approval_step' => 0,
        ];
    }

    // ── States ──────────────────────────────────────────────────────────

    public function draft(): static
    {
        return $this->state(fn () => ['status' => RequestStatus::Draft, 'current_approval_step' => 0]);
    }

    public function pendingSdm(): static
    {
        return $this->state(fn () => [
            'status' => RequestStatus::UnderSdmReview,
            'current_approval_step' => 1,
            'submitted_at' => now(),
        ]);
    }

    public function pendingFinance(): static
    {
        return $this->state(fn () => [
            'status' => RequestStatus::UnderFinanceReview,
            'current_approval_step' => 2,
            'submitted_at' => now(),
        ]);
    }

    public function pendingPimpinan(): static
    {
        return $this->state(fn () => [
            'status' => RequestStatus::UnderPimpinanReview,
            'current_approval_step' => 3,
            'submitted_at' => now(),
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => RequestStatus::FullyApproved,
            'current_approval_step' => 3,
            'submitted_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => RequestStatus::Rejected,
            'current_approval_step' => 1,
            'submitted_at' => now(),
        ]);
    }

    public function revisionRequired(int $step = 1): static
    {
        return $this->state(fn () => [
            'status' => RequestStatus::RevisionRequired,
            'current_approval_step' => $step,
            'submitted_at' => now(),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => RequestStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }
}
