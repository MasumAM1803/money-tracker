<?php

namespace Database\Seeders;

use App\Models\CategoryExpense;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // CategoryExpense::factory(5)->create();
        CategoryExpense::create([
            'name' => 'Bills',
            'description' => 'Category Bills is payment for some bills, like Electricity, Gas, Water, Tax, Loans etc',
        ]);

        CategoryExpense::create([
            'name' => 'Food & Drink',
            'description' => 'Category Food & Drink is payment for purchasing some food or drink',
        ]);

        CategoryExpense::create([
            'name' => 'Gift & Giving',
            'description' => 'Category Recreation & Entertainment is payment for the purchase of some gift (treat) or giving, like treat, weddings, thank u and get well son gifts, etc',
        ]);

        CategoryExpense::create([
            'name' => 'Home Supplies',
            'description' => 'Category Home is payment for purchasing household necessities, like rent, bills, mortgage, and insurance, cleaning (products or services), home improvements, repairs and decor etc',
        ]);

        CategoryExpense::create([
            'name' => 'Medical & Healthcare',
            'description' => 'Category Recreation & Entertainment is payment for the purchasing some medical or healthcare, like medical bills, gym membership, nutritionist, therapist, medication, insurance, dental care, etc',
        ]);

        CategoryExpense::create([
            'name' => 'Personal Tools',
            'description' => 'Category Utilities is payment for the purchasing some goods, like phone, pc/notebook, cable, clothes, etc',
        ]);

        CategoryExpense::create([
            'name' => 'Personal Spending',
            'description' => 'Category Personal Spending is payment for the purchasing some personal spending, like haircuts, massage/spa, hair color, beauty product etc',
        ]);
        
        CategoryExpense::create([
            'name' => 'Recreation & Entertainment',
            'description' => 'Category Recreation & Entertainment is payment for the purchasing some recreation or entertainment, like cinema, restaurants, coffee shop, Spotify, netflix, dinner parties, events, etc',
        ]);

        CategoryExpense::create([
            'name' => 'Savings',
            'description' => 'Category Savings is spending to saving like emergency fund, investing fund, home fund, fun savings, gift savings, etc',
        ]);

        CategoryExpense::create([
            'name' => 'Transportation',
            'description' => 'Category Recreation & Entertainment is payment for purchasing several transportation needs, like Fuel, Insurance, Road tax, Vehicle repairs, Parking, Travel cards, etc',
        ]);

        CategoryExpense::create([
            'name' => 'Miscellaneous',
            'description' => 'Category Recreation & Entertainment is payment for the purchase of some miscellaneous items, like Anything that doesn’t quite fit into any category, Unusual, non-recurring expenses',
        ]);
    }
}
