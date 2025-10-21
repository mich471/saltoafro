<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'username' => 'testuser',
            ]);
        }

        $this->call([
            \Database\Seeders\EstudianteSeeder::class,
            \Database\Seeders\ConvocatoriaSeeder::class,
            \Database\Seeders\UniversidadSeeder::class,
            \Database\Seeders\EventoSeeder::class,
            \Database\Seeders\GrupoTrabajoSeeder::class,
            \Database\Seeders\GrupoTrabajoTestUserSeeder::class,
            \Database\Seeders\ProyectoSeeder::class,
            \Database\Seeders\ProyectoTestUserSeeder::class,
            \Database\Seeders\CalificacionSeeder::class,
        ]);
    }
}
