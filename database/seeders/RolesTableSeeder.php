<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        $roles = ['admin','operator','viewer'];
        foreach ($roles as $r) {
            Role::create(['name'=>$r]);
        }
    }
}