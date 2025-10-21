<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Universidad;

class UniversidadSeeder extends Seeder
{
    public function run(): void
    {
        Universidad::create([
            'nombre' => 'Universidad Nacional',
            'descripcion' => 'Universidad pública con amplia oferta académica.',
            'logo' => null,
            'enlace' => 'https://unal.edu.co',
        ]);
        Universidad::create([
            'nombre' => 'Universidad del Municipio',
            'descripcion' => 'Institución aliada al programa SaltoAfro.',
            'logo' => null,
            'enlace' => 'https://universidadmunicipal.edu',
        ]);
    }
}
