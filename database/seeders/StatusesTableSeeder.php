<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;

class StatusesTableSeeder extends Seeder
{
    public function run()
    {
        $s = ['pendiente','en proceso','en ruta','entregado'];
        foreach ($s as $st) {
            Status::create(['name'=>$st]);
        }
    }
}