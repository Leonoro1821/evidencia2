<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            DepartmentsTableSeeder::class,
            RolesTableSeeder::class,
            StatusesTableSeeder::class,
        ]);

        \App\Models\User::factory(8)->create();
        \App\Models\Order::factory(30)->create();
    }
}