<?php

namespace Database\Factories;

use App\Models\LoanType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LoanType>
 */
class LoanTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'เงินกู้ฉุกเฉิน',
                'เงินกู้พัฒนาอาชีพ',
                'เงินกู้การศึกษา',
                'เงินกู้ทั่วไป',
            ]),
            'max_amount' => fake()->randomFloat(2, 10000, 100000),
            'interest_rate' => fake()->randomFloat(2, 0.5, 2.0),
            'max_terms' => fake()->randomElement([6, 12, 24, 36]),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
