<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GrupoTrabajo;

class GrupoTrabajoSeeder extends Seeder
{
    public function run(): void
    {
        GrupoTrabajo::create([
            'nombre' => 'Grupo Alfa',
            'descripcion' => 'Grupo de apoyo escolar en matemáticas.',
        ]);
        GrupoTrabajo::create([
            'nombre' => 'Grupo Beta',
            'descripcion' => 'Grupo de refuerzo en ciencias.',
        ]);
    }
}
