<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cargo;

class CargoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cargos = [
            ['nombre_cargo' => 'Desarrollador Full-Stack'],
            ['nombre_cargo' => 'Ingeniero de Datos'],
            ['nombre_cargo' => 'Analista QA'],
            ['nombre_cargo' => 'Líder Técnico'],
        ];

        foreach ($cargos as $cargo) {
            Cargo::firstOrCreate($cargo);
        }
    }
}
