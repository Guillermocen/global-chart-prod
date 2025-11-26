<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Plan;
use App\Models\Pozo;
use App\Models\Macolla;
use App\Models\Distrito;
use App\Models\Division;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Spatie\SimpleExcel\SimpleExcelReader;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DivDisMacPozSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = SimpleExcelReader::create(public_path('zlist/divdismacpoz act 28-01-25.xlsx'))
            ->useDelimiter(',')
            ->preserveDateTimeFormatting()
            ->getRows();

        $period = CarbonPeriod::since(env('GLOBAL_QUERY_MINDATE'))
            ->until(now())
            ->days(1); //

        foreach ($period as $date) {

            $dates[] = $date;
        }

        $rows->each(function (array $row) use ($dates) {
            // in the first pass $rowwill contain
            // ['email' => 'john@example.com', 'first_name' => 'john']

            if (Plan::where('nombre', $row['plan'])->get()->isEmpty() && ($row['plan'] != "")) {

                $cant_pozos = str_replace('Plan ', '', $row['plan']);
                Plan::create([
                    'nombre' => $row['plan'],
                    'cant_pozos' => $cant_pozos,
                    'created_by' => 01
                ]);
            }

            if (Division::where('nombre', $row['division'])->get()->isEmpty()) {
                Division::create([
                    'nombre' => $row['division'],
                    'created_by' => 01
                ]);
            }

            if (Distrito::where('nombre', $row['distrito'])->get()->isEmpty()) {

                Distrito::create([
                    'division_id' => Division::where('nombre', $row['division'])->first()->id,
                    'nombre' => $row['distrito'],
                    'created_by' => 01
                ]);
            }

            if (Macolla::where('nombre', $row['macolla'])->get()->isEmpty()) {

                Macolla::create([
                    'distrito_id' => Distrito::where('nombre', $row['distrito'])->first()->id,
                    'nombre' => $row['macolla'],
                    'created_by' => 01
                ]);
            }

            if (Pozo::where('nombre', $row['pozo'])->get()->isEmpty() && ($row['pozo'] != "")) {
                // $date = $dates[rand(0, count($dates) - 1)];
                $macolla_id = Macolla::where('nombre', $row['macolla'])->first()->id;

                $date = Carbon::createFromFormat('m/d/Y H:i', $row['fecha_fin']);

                $plan = Plan::where('nombre', $row['plan'])->first();
                $plan_id = $plan?->id;

                Pozo::create([
                    'macolla_id' => $macolla_id,
                    'nombre' => $row['pozo'],
                    'plan_id' => $plan_id,

                    'created_by' => 01,

                    'created_at' => $date,
                    'updated_at' => $date,

                    // 'created_at' => Carbon::createFromFormat('d/m/Y', $date)->startOfDay(),
                    // 'updated_at' => Carbon::createFromFormat('d/m/Y', $date)->startOfDay(),

                    // 'created_at' => now()->startOfDay(),
                    // 'updated_at' => now()->startOfDay(),
                ]);
            }
        });

        foreach (Macolla::all() as $macolla) {
            $pozoMasAntiguo = Pozo::query()
                ->where('macolla_id', $macolla->id)
                ->oldest()
                ->first();

            if ($pozoMasAntiguo) {
                // dd($pozoMasAntiguo, $macolla->id);
                $macolla->created_at = $pozoMasAntiguo->created_at;
                $macolla->updated_at = $pozoMasAntiguo->created_at;

                $macolla->save();
            }
        }

        foreach (Distrito::all() as $distrito) {
            $macollaMasAntiguo = Macolla::query()
                ->where('distrito_id', $distrito->id)
                ->oldest()
                ->first();

            if ($macollaMasAntiguo) {
                $distrito->created_at = $macollaMasAntiguo->created_at;
                $distrito->updated_at = $macollaMasAntiguo->created_at;

                $distrito->save();
            }
        }

        foreach (Division::all() as $division) {
            $distritoMasAntiguo = Distrito::query()
                ->where('division_id', $division->id)
                ->oldest()
                ->first();

            if ($distritoMasAntiguo) {
                $division->created_at = $distritoMasAntiguo->created_at;
                $division->updated_at = $distritoMasAntiguo->created_at;

                $division->save();
            }
        }


        foreach (Plan::withCount('pozos')->get() as $plan) {
            if ($plan->pozos_count >= $plan->cant_pozos) {
                $plan->esta_completado = true;
                $plan->save();
            }
        }
    }
}
