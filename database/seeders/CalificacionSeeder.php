<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Calificacion;
use App\Models\Proyecto;
use App\Models\User;

class CalificacionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $proyecto = Proyecto::first();
        Calificacion::create([
            'proyecto_id' => $proyecto ? $proyecto->id : null,
            'user_id' => $user ? $user->id : null,
            'valor' => 5,
            'comentario' => 'Excelente iniciativa, muy útil para la comunidad.',
        ]);
        Calificacion::create([
            'proyecto_id' => $proyecto ? $proyecto->id : null,
            'user_id' => $user ? $user->id : null,
            'valor' => 4,
            'comentario' => 'Buen trabajo, pero se puede mejorar la presentación.',
        ]);
    }
}
