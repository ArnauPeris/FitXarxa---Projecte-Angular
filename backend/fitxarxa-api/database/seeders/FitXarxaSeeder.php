<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Entrenador;
use App\Models\Sessio;

class FitXarxaSeeder extends Seeder
{
    public function run(): void
    {
        $entrenador = Entrenador::create([
            'nom' => 'Joan',
            'cognoms' => 'Garcia',
            'imatge' => null
        ]);

        Sessio::create([
            'titol' => 'Zumba',
            'dataP' => '2025-06-15',
            'places' => 20,
            'entrenador_id' => $entrenador->id
        ]);

        Sessio::create([
            'titol' => 'Spinning',
            'dataP' => '2025-06-20',
            'places' => 15,
            'entrenador_id' => $entrenador->id
        ]);
    }
}