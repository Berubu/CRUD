<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Director;
use App\Models\Direccion;

class DirectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Director::create([
            'director_id' => 1,
            'nombre' => 'Juan Perez',
            'telefono' => '1234567890',
            'email' => 'juan.perez@example.com'
        ]);

        Director::create([
            'director_id' => 2,
            'nombre' => 'Maria Lopez',
            'telefono' => '0987654321',
            'email' => 'maria.lopez@example.com'
        ]);

        Director::create([
            'director_id' => 3,
            'nombre' => 'Carlos Sanchez',
            'telefono' => '5555555555',
            'email' => 'carlos.sanchez@example.com'
        ]);

    }
}
