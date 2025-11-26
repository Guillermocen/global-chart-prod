<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Pozo;
use Carbon\CarbonPeriod;
use App\Models\RegistroPozo;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RegistroPozoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    private function generateRandomString(int $length = 10)
    {
        return substr(
            str_shuffle(
                str_repeat(
                    $x = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ',
                    ceil($length / strlen($x))
                )
            ),
            1,
            $length
        );
    }

    public function run(): void
    {

        $period = CarbonPeriod::since(env('GLOBAL_QUERY_MINDATE'))
            ->until(now())
            ->days(1); //

        $dates = [];
        foreach ($period as $date) {
            $dates[] = $date->startOfDay();
        }

        // $pozos = Pozo::pluck('id');
        $registroPozos = [];
        foreach ($dates as $date) {
            foreach (Pozo::whereDate('created_at', '<=', $date)->pluck('id') as $pozo) {
                if (rand(0, 1)) {
                    $is_active = true;
                    $observacion = '';
                    $pot_diario = rand(100, 300);
                    $pot_acumulado = rand(10000, 1000000);
                } else {
                    $is_active = false;
                    $observacion = $this->generateRandomString(rand(100, 200));
                    $pot_diario = rand(100, 300);
                    $pot_acumulado = rand(10000, 50000);
                }

                $registroPozos[] = [
                    'pozo_id' => $pozo,
                    'is_active' => $is_active,
                    'observacion' => $observacion,

                    'potencial_diario' => $pot_diario,
                    'potencial_acumulado' => $pot_acumulado,

                    'created_by' => 1,
                    'created_at' => $date,
                    'updated_at' => $date
                ];
            }
        }

        // dd($registroPozos);
        $registroPozos = collect($registroPozos)->chunk(Pozo::count());
        foreach ($registroPozos as $rp) {
            RegistroPozo::insert($rp->toArray());
        }
    }
}
