<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Evento;
use App\Models\Universidad;

class EventoSeeder extends Seeder
{
    public function run(): void
    {
        $uni = Universidad::first();
        Evento::create([
            'titulo' => 'Jornada de Puertas Abiertas',
            'descripcion' => 'Evento para conocer la oferta académica.',
            'fecha' => now()->addDays(5),
            'lugar' => 'Auditorio Principal',
            'universidad_id' => $uni ? $uni->id : null,
        ]);
        Evento::create([
            'titulo' => 'Feria de Proyectos',
            'descripcion' => 'Exposición de proyectos de estudiantes.',
            'fecha' => now()->addDays(15),
            'lugar' => 'Plaza Central',
            'universidad_id' => $uni ? $uni->id : null,
        ]);
    }
}
