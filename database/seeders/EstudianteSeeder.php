<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EstudianteSeeder extends Seeder
{
    public function run(): void
    {
        $estudiantes = [
            [
                'nombre' => 'Juan',
                'apellido' => 'Pérez',
                'cedula' => '12345678',
                'email' => 'juan.perez@example.com',
                'fecha_nacimiento' => '2000-01-01',
            ],
            [
                'nombre' => 'Ana',
                'apellido' => 'García',
                'cedula' => '87654321',
                'email' => 'ana.garcia@example.com',
                'fecha_nacimiento' => '2001-05-15',
            ],
            [
                'nombre' => 'Carlos',
                'apellido' => 'López',
                'cedula' => '11223344',
                'email' => 'carlos.lopez@example.com',
                'fecha_nacimiento' => '1999-11-30',
            ],
        ];
        foreach ($estudiantes as $est) {
            if (!DB::table('estudiantes')->where('cedula', $est['cedula'])->exists()) {
                DB::table('estudiantes')->insert([
                    'nombre' => $est['nombre'],
                    'apellido' => $est['apellido'],
                    'cedula' => $est['cedula'],
                    'email' => $est['email'],
                    'fecha_nacimiento' => $est['fecha_nacimiento'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
