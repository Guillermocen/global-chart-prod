<?php

namespace App\Livewire\FullViews;

use App\Models\Pozo;
use Livewire\Component;
use App\Models\Distrito;
use Carbon\CarbonPeriod;
use Livewire\Attributes\On;
use Illuminate\Support\Collection;
use App\CustomHelpers\TipoFechaConverter;

class GPozosRehabilitados extends Component
{
    public array $tipoGraficos = [
        ['title' => 'Línea', 'value' => 'line', 'icon' => 'fa-chart-line'],
        ['title' => 'Barra', 'value' => 'bar', 'icon' => 'fa-chart-bar'],
    ];
    public string $chartType = 'line';

    public array $tipoFechas = [
        ['title' => 'Últimos 7 días', 'value' => '7d', 'symbol' => '7D'],
        ['title' => 'Últimos 15 días', 'value' => '15d', 'symbol' => '15D'],
        ['title' => 'Últimos 1 mes', 'value' => '4sem', 'symbol' => '1M'],
        // ['title' => 'Últimos 2 meses', 'value' => '8sem', 'symbol' => ''],
        ['title' => 'Últimos 3 meses', 'value' => '12sem', 'symbol' => '3M'],
        ['title' => 'Últimos 6 meses', 'value' => '6m', 'symbol' => '6M'],
        // ['title' => 'Últimos 9 meses', 'value' => '9m', 'symbol' => ''],
        ['title' => 'Últimos 12 meses', 'value' => '12m', 'symbol' => '1Y'],
    ];
    public string $period;

    public array $tipoAreasProd = [
        ['title' => 'Todas', 'value' => ''],
    ];
    public $areaProd;

    public bool $fullView = false;

    public $refreshTime = '300s'; //segundos de refresh 5 min

    public bool $darkModeIsOn = false;

    public function mount()
    {
        $this->period = $this->tipoFechas[0]['value'];
        $this->areaProd = $this->tipoAreasProd[0]['value'];

        foreach (Distrito::all() as $dis) {
            $this->tipoAreasProd[] = [
                'title' => $dis->nombre,
                'value' => $dis->id
            ];
        }
    }

    public function render()
    {
        // dd($this->generateChartData($this->period));

        return view('livewire.full-views.g-pozos-rehabilitados', [
            'chartData' => $this->generateChartData($this->period),
        ])->layout('components.layouts.fullViewApp');
    }

    //// custom ////
    #[On('darkModeSwitchRefreshChart')]
    public function updateChart(): void
    {
        $this->dispatch(
            'refreshChart',
            chartType: $this->chartType,
            chartData: $this->generateChartData($this->period)
        );
    }

    //// hooks /////
    public function updatedChartType(): void
    {
        $this->updateChart();
    }

    public function updatedPeriod(): void
    {
        $this->updateChart();
    }

    public function updatedAreaProd(): void
    {
        $this->updateChart();
    }


    //// privates //////
    private function generateChartData(string $usePeriod): Collection
    {

        return match ($usePeriod) {
            '7d', '15d' => $this->getDataInDays($usePeriod),
            '4sem', '8sem', '12sem' => $this->getDataInWeeks($usePeriod),
            '6m', '9m', '12m' => $this->getDataInMonths($usePeriod)
        };
    }

    private function getDataInDays(string $usePeriod)
    {
        $period = TipoFechaConverter::getPeriod($usePeriod);

        $fechaDesde = now()->subDays($period - 1)->startOfDay();
        // $fechaHasta = now()->subDays(1)->endOfDay();
        $fechaHasta = now()->endOfDay();

        $pozosData = Pozo::query()
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                DATE_FORMAT(pozos.created_at, "%d/%m/%Y") as fecha,
                count(pozos.id) as cant_pozos
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('pozos.created_at', '>=', $fechaDesde)
            ->whereDate('pozos.created_at', '<=', $fechaHasta)
            ->groupBy('pozos.created_at')
            ->get();

        // ->map(function ($value) {
        //     return (object) [
        //         'fecha' => $value->created_at->format(env('GLOBAL_QUERY_FORMAT_DATE')),
        //         'cant_pozos' => $value->cant_pozos
        //     ];
        // });


        $fechaDesde = now()->subDays($period - 1);
        // $fechaHasta = now()->subDays(1);
        $fechaHasta = now();

        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->days(1);

        return collect($dateRange)->map(function ($date) use ($pozosData) {
            $cant_pozos = 0;
            $fecha = $date->format(env('GLOBAL_QUERY_FORMAT_DATE'));

            if ($pozosData->contains('fecha', $fecha)) {
                $cant_pozos = $pozosData->firstWhere('fecha', $fecha)->cant_pozos;
            }

            return [
                'x' => $fecha,
                'y' => $cant_pozos
            ];
        });
    }

    private function getDataInWeeks(string $usePeriod)
    {
        $period = TipoFechaConverter::getPeriod($usePeriod);

        $fechaDesde = now()->subWeeks($period)->startOfDay();
        // $fechaHasta = now()->subDays(1)->endOfDay();
        $fechaHasta = now()->endOfDay();

        $pozosData = Pozo::query()
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                DATE_FORMAT(pozos.created_at, "%v") as weekNumber,
                count(pozos.id) as cant_pozos 
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('pozos.created_at', '>=', $fechaDesde)
            ->whereDate('pozos.created_at', '<=', $fechaHasta)
            ->groupBy('weekNumber')
            ->get();
        // ->map(function ($value) {
        //     return (object) [
        //         'weekNumber' => $value->weekNumber,
        //         'cant_pozos' => $value->cant_pozos
        //     ];
        // });


        $fechaDesde = now()->subWeeks($period - 1)->startOfWeek();
        // $fechaHasta = now()->subDays(1);
        $fechaHasta = now();
        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->weeks(1);

        return collect($dateRange)->map(function ($date) use ($pozosData) {
            $cant_pozos = 0;
            $fecha = $date->startOfWeek($date::MONDAY)->format(env('GLOBAL_QUERY_FORMAT_DATE'));

            if ($pozosData->contains('weekNumber', $date->week())) {
                $cant_pozos = $pozosData->firstWhere('weekNumber', $date->week())->cant_pozos;
            }

            return [
                'x' => $fecha,
                'y' => $cant_pozos
            ];
        });
    }

    private function getDataInMonths(string $usePeriod)
    {
        $period = TipoFechaConverter::getPeriod($usePeriod);

        $fechaDesde = now()->subMonths($period)->startOfDay();
        // $fechaHasta = now()->subDays(1)->endOfDay();
        $fechaHasta = now()->endOfDay();

        $pozosData = Pozo::query()
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                DATE_FORMAT(pozos.created_at, "%m/%Y") as fecha,
                count(pozos.id) as cant_pozos
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('pozos.created_at', '>=', $fechaDesde)
            ->whereDate('pozos.created_at', '<=', $fechaHasta)
            ->groupBy('fecha')
            ->get();
        // ->map(function ($value) {
        //     return (object) [
        //         'fecha' => $value->fecha,
        //         'cant_pozos' => $value->cant_pozos
        //     ];
        // });

        $fechaDesde = now()->subMonths($period - 1)->startOfMonth();
        // $fechaHasta = now()->subDays(1);
        $fechaHasta = now();
        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->month(1);

        return collect($dateRange)->map(function ($date) use ($pozosData) {
            $cant_pozos = 0;
            $fecha = $date->startOfMonth()->format(env('GLOBAL_QUERY_FORMAT_DATE'));

            if ($pozosData->contains('fecha', $date->format(env('GLOBAL_QUERY_FORMAT_DATE_MONTH')))) {
                $cant_pozos = $pozosData->firstWhere('fecha', $date->format(env('GLOBAL_QUERY_FORMAT_DATE_MONTH')))->cant_pozos;
            }

            return [
                'x' => $fecha,
                'y' => $cant_pozos
            ];
        });
    }
}
