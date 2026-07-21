<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dependencia;

class DependenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dependencia::create([
            'nombre' => 'Secretaria de Gobierno',
            'siglas' => 'SEGOB',
            'descripcion' => 'Atención al desarollo politico del estado',
        ]);

        Dependencia::create([
            'nombre' => 'Secretaria de Finanzas',
            'siglas' => 'SFA',
            'descripcion' => 'Atención al desarollo financiero del estado',
        ]);

        Dependencia::create([
            'nombre' => 'Secretaria de Salud',
            'siglas' => 'SSM',
            'descripcion' => 'Atención al desarollo de la salud del estado',
        ]);
    }
}
