<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            'role_number' => 0,
            'name' => 'Admin'
        ]);
        Role::create([
            'role_number' => 1,
            'name' => 'User'
        ]);
        Role::create([
            'role_number' => 2,
            'name' => 'Customer'
        ]);
    }
}
