<?php

namespace App\Livewire\Consultas;

use Carbon\Carbon;
use App\Models\Pozo;
use App\Models\Macolla;
use App\Models\Taladro;
use Livewire\Component;
use App\Models\Distrito;
use App\Models\Division;
use App\Models\RegistroPozo;
use App\Models\RegistroTaladro;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PotencialPorDistritos extends Component
{
    public Collection $divisiones;
    public Collection $distritos;
    public Collection $macollas;
    public Collection $pozos;
    public Collection $taladros;

    public array $dates = [
        'latest' => null,
        'former' => null,
        'oldest' => null
    ];

    public array $numMacollasByDistrito;
    public array $numPozosByDistrito;
    public array $numPozosByDivision;

    public object $locationTaladrosByDistrito;

    public array $latestTotalesPotencialByDistrito;
    public array $latestTotalesPotencialDiferidoByDistrito;

    // public Collection $formerTotalesPotencialByDistrito;

    public array $latestTotalesPotencialByDivision;
    public array $latestTotalesPotencialDiferidoByDivision;

    public function mount()
    {
        $this->divisiones = Division::orderBy('nombre', 'desc')->get();
        $this->distritos = Distrito::orderBy('nombre', 'desc')->get();
        $this->taladros = Taladro::orderBy('nombre')->get();


        $this->dates['latest'] = now()->format(env('GLOBAL_QUERY_FORMAT_DATE'));
        $this->dates['former'] = now()->subDays(1)->format(env('GLOBAL_QUERY_FORMAT_DATE'));
        $this->dates['oldest'] = is_null(RegistroTaladro::oldest()->first())
            ? $this->dates['latest']
            : RegistroTaladro::oldest()->first()->created_at->format(env('GLOBAL_QUERY_FORMAT_DATE'));
    }

    public function render()
    {
        $this->loadViewData();

        // dd($this->locationTaladrosByDistrito);

        return view('livewire.consultas.potencial-por-distritos')
            ->layout('layouts.app');
    }

    private function loadViewData(): void
    {
        $latestDate = Carbon::createFromFormat(env('GLOBAL_QUERY_FORMAT_DATE'), $this->dates['latest'])->endOfDay();

        // $cantRegistrosExistentes = RegistroPozo::query()
        //     ->whereDate('created_at', $latestDate)
        //     ->get();

        $this->numMacollasByDistrito = $this->getnumMacollasByDistrito();
        $this->numPozosByDistrito = $this->getnumPozosByDistrito();
        $this->numPozosByDivision = $this->getnumPozosByDivision();

        $this->latestTotalesPotencialByDistrito = $this->getTotalesPotencialByDistrito(date: $latestDate, potencialDiferido: false);

        $this->latestTotalesPotencialDiferidoByDistrito = $this->getTotalesPotencialByDistrito(date: $latestDate, potencialDiferido: true);

        $this->locationTaladrosByDistrito = $this->getLocationTaladrosByDistrito($latestDate);


        $this->latestTotalesPotencialByDivision = $this->getTotalesPotencialByDivision();
        $this->latestTotalesPotencialDiferidoByDivision = $this->getTotalesPotencialDiferidoByDivision();
        // dd($this->getTotalesPotencialByDistrito(date: $latestDate, potencialDiferido: true));
    }

    private function getTotalesPotencialByDistrito(Carbon $date, bool $potencialDiferido = false): array
    {
        $queryTotalesPotencialByDistrito = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->join('distritos', 'macollas.distrito_id', '=', 'distritos.id')
            ->selectRaw('
                    macollas.distrito_id,
                    distritos.nombre,
                    distritos.division_id,
                    SUM(rp.potencial_diario) as sum_pot_diario, 
                    SUM(rp.potencial_acumulado) as sum_pot_acumulado
            ')
            ->whereNot('rp.is_active', $potencialDiferido)
            ->whereDate('rp.created_at', $date)
            ->groupBy('macollas.distrito_id', 'distritos.nombre', 'distritos.division_id')
            ->get();
        // dd($queryTotalesPotencialByDistrito);

        return $this->distritos->mapWithKeys(function ($distrito) use ($queryTotalesPotencialByDistrito) {
            $sum_pot_diario = 0;
            $sum_pot_acumulado = 0;

            if ($queryTotalesPotencialByDistrito->contains('distrito_id', $distrito->id)) {
                $sum_pot_diario = $queryTotalesPotencialByDistrito->firstWhere('distrito_id', $distrito->id)->sum_pot_diario;
                $sum_pot_acumulado = $queryTotalesPotencialByDistrito->firstWhere('distrito_id', $distrito->id)->sum_pot_acumulado;
            }

            return [
                $distrito->id => (object) [
                    'distrito_id' => $distrito->id,
                    'division_id' => $distrito->division_id,
                    'nombre' => $distrito->nombre,
                    'sum_pot_diario' => $sum_pot_diario,
                    'sum_pot_acumulado' => $sum_pot_acumulado
                ]
            ];
        })->toArray();
    }

    private function getNumMacollasByDistrito(): array
    {
        $countMacollasByDistrito = Distrito::query()
            ->withCount('macollas')
            ->orderBy('nombre', 'desc')
            ->get();


        return $this->distritos->mapWithKeys(function ($distrito) use ($countMacollasByDistrito) {
            $macollas_count = 0;
            if ($countMacollasByDistrito->contains('id', $distrito->id)) {
                $macollas_count = $countMacollasByDistrito->firstWhere('id', $distrito->id)->macollas_count;
            }

            return [$distrito->id => $macollas_count];
        })->toArray();
    }

    private function getNumPozosByDistrito(): array
    {
        $countPozosByDistrito = Pozo::query()
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->join('distritos', 'macollas.distrito_id', '=', 'distritos.id')
            ->selectRaw('
                distrito_id,
                COUNT(pozos.id) as pozos_count
            ')
            ->groupBy('distrito_id')
            ->get();

        return $this->distritos->mapWithKeys(function ($distrito) use ($countPozosByDistrito) {
            $pozos_count = 0;
            if ($countPozosByDistrito->contains('distrito_id', $distrito->id)) {
                $pozos_count = $countPozosByDistrito->firstWhere('distrito_id', $distrito->id)->pozos_count;
            }

            return [$distrito->id => $pozos_count];
        })->toArray();
    }

    private function getLocationTaladrosByDistrito(Carbon $date): object
    {
        $queryTaladrosActivos = DB::table('registro_taladros', as: 'rt')
            ->join('macollas as mac', 'rt.macolla_id', '=', 'mac.id')
            ->join('distritos as dis', 'mac.distrito_id', '=', 'dis.id')
            ->selectRaw('
                mac.distrito_id,
                dis.nombre,
                dis.division_id,
                COUNT(*) as count_taladros
            ')
            ->whereDate('rt.created_at', $date)
            ->groupBy('mac.distrito_id', 'dis.nombre', 'dis.division_id')
            ->get();

        return $this->distritos->map(function ($distrito) use ($queryTaladrosActivos) {
            $count_taladros = 0;
            if ($queryTaladrosActivos->contains('distrito_id', $distrito->id)) {
                $count_taladros = $queryTaladrosActivos->firstWhere('distrito_id', $distrito->id)->count_taladros;
            }

            return (object) [
                'distrito_id' => $distrito->id,
                'division_id' => $distrito->division_id,
                'dis_nombre' => $distrito->nombre,
                'count_taladros' => $count_taladros,
            ];
        });
    }

    private function getTotalesPotencialByDivision(): array
    {
        $result = [];
        foreach ($this->divisiones as $division) {
            $total = 0;
            foreach ($this->distritos as $distrito) {
                if ($distrito->division_id == $division->id) {
                    $total += $this->latestTotalesPotencialByDistrito[$distrito->id]->sum_pot_acumulado;
                }
            }

            // entre 1 millon para expresar en MMBND
            $result[$division->id] = $total / 1000000;
        }

        return $result;
    }

    private function getTotalesPotencialDiferidoByDivision(): array
    {
        $result = [];
        foreach ($this->divisiones as $division) {
            $total = 0;
            foreach ($this->distritos as $distrito) {
                if ($distrito->division_id == $division->id) {
                    $total += $this->latestTotalesPotencialDiferidoByDistrito[$distrito->id]->sum_pot_diario;
                }
            }
            // entre 1 millon para expresar en MBND
            $result[$division->id] = $total / 1000;
        }

        return $result;
    }

    private function getNumPozosByDivision(): array
    {
        $result = [];
        foreach ($this->divisiones as $division) {
            $total = 0;
            foreach ($this->distritos as $distrito) {
                if ($distrito->division_id == $division->id) {
                    $total += $this->numPozosByDistrito[$distrito->id];
                }
            }

            $result[$division->id] = $total;
        }

        return $result;
    }

}
