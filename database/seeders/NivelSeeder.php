<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Nivel;

class NivelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $niveles = [
            ['salario' => 22000.00],
            ['salario' => 35000.00],
            ['salario' => 50000.00],
            ['salario' => 70000.00],
        ];

        foreach ($niveles as $nivel) {
            Nivel::firstOrCreate($nivel);
        }
    }
}
