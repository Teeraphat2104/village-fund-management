<?php

namespace Database\Factories;

use App\Models\Loan;
use App\Models\LoanType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'loan_type_id' => LoanType::factory(),
            'amount' => fake()->randomFloat(2, 5000, 50000),
            'terms' => fake()->randomElement([6, 12, 24]),
            'purpose' => fake()->sentence(),
            'status' => 'pending',
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_by' => User::factory()->admin(),
            'approved_amount' => $attributes['amount'],
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'approved_by' => User::factory()->admin(),
            'rejection_reason' => fake()->sentence(),
        ]);
    }

    public function disbursed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'disbursed',
            'approved_by' => User::factory()->admin(),
            'approved_amount' => $attributes['amount'],
            'disbursed_at' => now(),
        ]);
    }
}
