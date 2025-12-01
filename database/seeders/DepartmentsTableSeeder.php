<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentsTableSeeder extends Seeder
{
    public function run()
    {
        $departments = ['Soporte','Logística','Ventas','Administración'];
        foreach ($departments as $d) {
            Department::create(['name'=>$d]);
        }
    }
}