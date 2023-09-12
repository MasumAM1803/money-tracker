<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        User::factory()
            ->count(5)
            ->sequence(fn($seq) => ['email' => 'user' . $seq->index . '@gmail.com'])
            ->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            UserSeeder::class,
            RoleSeeder::class,
            CategoryIncomeSeeder::class,
            CategoryExpenseSeeder::class,
            IncomeSeeder::class,
            ExpenseSeeder::class,
            DetailIncomeSeeder::class,
            DetailExpenseSeeder::class,
        ]);
    }
}
