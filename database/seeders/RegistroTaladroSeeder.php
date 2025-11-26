<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Macolla;
use App\Models\Taladro;
use Carbon\CarbonPeriod;
use App\Models\RegistroTaladro;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RegistroTaladroSeeder extends Seeder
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

        // $taladros = Taladro::pluck('id');
        $macollas = Macolla::pluck('id');

        $registrosTaladros = [];
        foreach ($dates as $date) {
            foreach (Taladro::whereDate('created_at', '<=', $date)->pluck('id') as $taladro) {
                if (rand(0, 1)) {
                    $is_active = true;
                    $observacion = $this->generateRandomString(rand(100, 200));
                } else {
                    $is_active = false;
                    $observacion = $this->generateRandomString(rand(100, 200));
                }

                $registrosTaladros[] = [
                    'taladro_id' => $taladro,
                    'macolla_id' => $macollas[rand(0, $macollas->count() - 1)],
                    'is_active' => $is_active,
                    'observacion' => $observacion,

                    'created_by' => 1,
                    'created_at' => $date,
                    'updated_at' => $date
                ];
            }
        }

        $registrosTaladros = collect($registrosTaladros)->chunk(Taladro::count());
        foreach ($registrosTaladros as $rt) {
            RegistroTaladro::insert($rt->toArray());
        }
    }
}
