<?php

namespace Database\Seeders;

use App\Models\Taladro;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TaladroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $taladros = [
            'GECL-101',
            'GECL-102',
            'GECL-103',
            'GECL-104',
            'GECL-105',
            'GECL-106',
            'GECL-FB-107',
            'GECL-108',
            'GECL-109',
        ];

        // $period = CarbonPeriod::since(env('GLOBAL_QUERY_MINDATE'))
        // ->until(now())
        // ->days(1); //

        // foreach ($period as $date) {
        //     $dates[] = $date;
        // }


        foreach ($taladros as $taladro) {
            Taladro::create([
                'nombre' => $taladro,

                'created_by' => 1,
                'updated_by' => 1,

            ]);
        }
    }
}
