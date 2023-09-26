<?php

namespace Database\Seeders;

use App\Models\CategoryIncome;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryIncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // CategoryIncome::factory(5)->create();
        CategoryIncome::create([
            'name' => 'Salary',
            'description' => '',
        ]);
        CategoryIncome::create([
            'name' => 'Selling',
            'description' => '',
        ]);
        CategoryIncome::create([
            'name' => 'Stock investments',
            'description' => '',
        ]);
        CategoryIncome::create([
            'name' => 'Affiliate marketing',
            'description' => '',
        ]);
        CategoryIncome::create([
            'name' => 'Renting',
            'description' => '',
        ]);
        CategoryIncome::create([
            'name' => 'Secret shopping and rewards',
            'description' => '',
        ]);
        CategoryIncome::create([
            'name' => 'Modern media content creation',
            'description' => 'blogging, vlogging, podcasts etc',
        ]);
    }
}
