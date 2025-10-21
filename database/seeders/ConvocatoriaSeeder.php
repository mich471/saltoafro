<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Convocatoria;

class ConvocatoriaSeeder extends Seeder
{
    public function run(): void
    {
        Convocatoria::create([
            'titulo' => 'Convocatoria 2025',
            'descripcion' => 'Convocatoria para el ciclo 2025 del programa SaltoAfro.',
            'fecha_inicio' => now()->subDays(10),
            'fecha_fin' => now()->addDays(20),
            'archivo' => null,
        ]);
        Convocatoria::create([
            'titulo' => 'Convocatoria Especial',
            'descripcion' => 'Convocatoria especial para proyectos comunitarios.',
            'fecha_inicio' => now()->subDays(5),
            'fecha_fin' => now()->addDays(10),
            'archivo' => null,
        ]);
    }
}
