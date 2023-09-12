<?php

namespace Database\Factories;

use App\Models\CategoryExpense;
use App\Models\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetailExpense>
 */
class DetailExpenseFactory extends Factory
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
            'category_id' => CategoryExpense::all()->count(),
            'expense_id' => Expense::all()->count(),
            'date_expense' => $this->faker->dateTime()
        ];
    }
}
