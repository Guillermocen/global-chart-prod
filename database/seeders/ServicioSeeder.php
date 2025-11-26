<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ServicioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $servicios = [
            'SERVICIO MAYOR',
            'SERVICIO MENOR',
            'COILED TUBING',
            'SUPERFICIE',
            'DIFERIDOS'
        ];

        foreach ($servicios as $servicio) {
            Servicio::create([
                'nombre' => $servicio
            ]);
        }

    }
}
