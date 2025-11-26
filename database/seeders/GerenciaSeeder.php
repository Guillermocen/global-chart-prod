<?php

namespace Database\Seeders;

use App\Models\Gerencia;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GerenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $gerencias = [
            ['nombre' => 'GERENCIA DE IT', ],
            ['nombre' => 'PRESIDENCIA', ],
            ['nombre' => 'GERENCIA GENERAL', ],
            ['nombre' => 'GERENCIA DE LEGAL', ],
            ['nombre' => 'GERENCIA DE YACIMIENTO', ],
            ['nombre' => 'GERENCIA DE FINANZAS', ],
            ['nombre' => 'GERENCIA DE PROCURA Y CONTRATACIONES', ],
            ['nombre' => 'GERENCIA DE ESTIMACIÓN DE COSTOS', ],
            ['nombre' => 'GERENCIA DE INFRAESTRUCTURA', ],
            ['nombre' => 'GERENCIA DE LOGÍSTICA OPERACIONAL', ],
            ['nombre' => 'GERENCIA DE PLANIFICACIÓN', ],
            ['nombre' => 'GERENCIA DE RECURSOS HUMANOS', ],
            ['nombre' => 'GERENCIA DE SEGURIDAD INTEGRAL', ],
            ['nombre' => 'GERENCIA DE SERVICIOS A POZOS', ],
            ['nombre' => 'GERENCIA DE SIHO', ],
        ];
        foreach ($gerencias as $gerencia) {
            Gerencia::create($gerencia);
        }
    }
}
