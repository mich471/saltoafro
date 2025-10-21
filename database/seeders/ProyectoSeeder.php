<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proyecto;
use App\Models\User;
use App\Models\GrupoTrabajo;

class ProyectoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $grupo = GrupoTrabajo::first();
        Proyecto::create([
            'titulo' => 'Proyecto de Matemáticas',
            'descripcion' => 'Un proyecto de refuerzo en matemáticas para estudiantes de secundaria.',
            'user_id' => $user ? $user->id : null,
            'grupo_trabajo_id' => $grupo ? $grupo->id : null,
            'archivo' => null,
        ]);
        Proyecto::create([
            'titulo' => 'Proyecto de Ciencias',
            'descripcion' => 'Un proyecto de divulgación científica en el municipio.',
            'user_id' => $user ? $user->id : null,
            'grupo_trabajo_id' => $grupo ? $grupo->id : null,
            'archivo' => null,
        ]);
    }
}
