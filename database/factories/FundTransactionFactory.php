<?php

namespace Database\Factories;

use App\Models\FundTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FundTransaction>
 */
class FundTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['income', 'expense']),
            'category' => fake()->randomElement([
                'เงินสัจจะ',
                'ดอกเบี้ย',
                'เบี้ยปรับ',
                'ค่าใช้จ่าย',
                'เงินกู้',
            ]),
            'amount' => fake()->randomFloat(2, 100, 10000),
            'description' => fake()->sentence(),
            'recorded_by' => User::factory()->admin(),
            'transaction_date' => fake()->dateTimeBetween('-3 months', 'now'),
        ];
    }

    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'income',
        ]);
    }

    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'expense',
        ]);
    }
}
