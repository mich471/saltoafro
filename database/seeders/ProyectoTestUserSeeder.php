<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proyecto;

class ProyectoTestUserSeeder extends Seeder
{
    public function run(): void
    {
        // Crea 3 proyectos de prueba para el usuario con id=1
        for ($i = 1; $i <= 3; $i++) {
            Proyecto::create([
                'titulo' => "Proyecto de prueba $i",
                'descripcion' => "Descripción del proyecto de prueba número $i para el usuario 1.",
                'user_id' => 1,
                'grupo_trabajo_id' => null, // Puedes asignar un grupo si lo deseas
                'archivo' => null,
            ]);
        }
    }
}
