<?php

namespace Database\Factories;

use App\Models\CategoryIncome;
use App\Models\Income;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetailIncome>
 */
class DetailIncomeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => fake()->word(),
            'description' => fake()->text(),
            'sub_total' => fake()->numberBetween(500, 1000000),
            'category_id' => CategoryIncome::all()->count(),
            'income_id' => Income::all()->count(),
            'date_income' => $this->faker->dateTime()
        ];
    }
}
