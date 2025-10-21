<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GrupoTrabajo;
use App\Models\User;

class GrupoTrabajoTestUserSeeder extends Seeder
{
    public function run(): void
    {
        // Crea un grupo de ejemplo y lo asocia al usuario 1
        $grupo = GrupoTrabajo::create([
            'nombre' => 'Grupo de Ejemplo Usuario 1',
            'descripcion' => 'Grupo creado para pruebas automáticas del usuario 1.',
        ]);

        $user = User::find(1);
        if ($user) {
            $grupo->estudiantes()->attach($user->id);
        }
    }
}
