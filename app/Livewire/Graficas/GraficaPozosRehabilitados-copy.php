<?php

namespace App\Livewire\Graficas;

use App\Models\Pozo;
use Livewire\Component;
use App\Models\Distrito;
use Carbon\CarbonPeriod;
use Livewire\Attributes\On;
use Illuminate\Support\Collection;
use App\CustomHelpers\TipoFechaConverter;

class GraficaPozosRehabilitados extends Component
{
    public array $tiposGrafico = [
        ['title' => 'Líneas', 'value' => 'line'],
        ['title' => 'Barras', 'value' => 'bar'],
    ];
    public string $chartType = 'line';

    public array $tiposFecha = [
        ['title' => 'Últimos 7 días', 'value' => '7d'],
        ['title' => 'Últimos 15 días', 'value' => '15d'],
        ['title' => 'Últimos 1 mes', 'value' => '4sem'],
        ['title' => 'Últimos 2 meses', 'value' => '8sem'],
        ['title' => 'Últimos 3 meses', 'value' => '12sem'],
        ['title' => 'Últimos 6 meses', 'value' => '6m'],
        ['title' => 'Últimos 9 meses', 'value' => '9m'],
        ['title' => 'Últimos 12 meses', 'value' => '12m'],
    ];
    public string $period;

    public array $tiposAreaProd = [
        ['title' => 'Todas', 'value' => ''],
    ];
    public $areaProd;

    public bool $fullView = false;

    public $refreshTime = '300s'; //segundos de refresh 5 min


    public function mount()
    {
        $this->period = $this->tiposFecha[0]['value'];
        $this->areaProd = $this->tiposAreaProd[0]['value'];

        foreach (Distrito::all() as $dis) {
            $this->tiposAreaProd[] = [
                'title' => $dis->nombre,
                'value' => $dis->id
            ];
        }
    }

    public function render()
    {

        return view('livewire.graficas.grafica-pozos-rehabilitados', [
            'chartData' => $this->generateChartData($this->period),
        ])
            // ->layout('layouts.graficasFullView');
            ->layout('layouts.app');
    }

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

    #[On('refreshChart')]
    public function updateChart(): void
    {
        $this->dispatch(
            'updateChart',
            chartType: $this->chartType,
            chartData: $this->generateChartData($this->period)
        );
    }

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

        $fechaDesde = now()->subDays($period)->startOfDay();
        $fechaHasta = now()->subDays(1)->endOfDay();

        $pozosData = Pozo::query()
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                count(pozos.id) as cant_pozos, 
                pozos.created_at
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('pozos.created_at', '>=', $fechaDesde)
            ->whereDate('pozos.created_at', '<=', $fechaHasta)
            ->groupBy('pozos.created_at')
            ->get()

            ->map(function ($value) {
                return (object) [
                    'fecha' => $value->created_at->format('d/m/Y'),
                    'cant_pozos' => $value->cant_pozos
                ];
            });


        $fechaDesde = now()->subDays($period);
        $fechaHasta = now()->subDays(1);

        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->days(1);

        return collect($dateRange)->map(function ($date) use ($pozosData) {
            $cant_pozos = 0;
            $fecha = $date->format('d/m/Y');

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
        $fechaHasta = now()->subDays(1)->endOfDay();
        $pozosData = Pozo::query() // STRFTIME("%m/%Y", created_at) as fecha
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                count(pozos.id) as cant_pozos, 
                STRFTIME("%W", pozos.created_at) as weekNumber,
                STRFTIME("%Y-%m-%d", pozos.created_at) as dia
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('pozos.created_at', '>=', $fechaDesde)
            ->whereDate('pozos.created_at', '<=', $fechaHasta)
            ->groupBy('weekNumber')
            ->get()
            ->map(function ($value) {
                return (object) [
                    'weekNumber' => $value->weekNumber,
                    'cant_pozos' => $value->cant_pozos
                ];
            });


        $fechaDesde = now()->subWeeks($period - 1)->startOfWeek();
        $fechaHasta = now()->subDays(1);

        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->weeks(1);


        return collect($dateRange)->map(function ($date) use ($pozosData) {
            $cant_pozos = 0;
            $fecha = $date->startOfWeek($date::MONDAY)->format('d/m/Y');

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
        $fechaHasta = now()->subDays(1)->endOfDay();

        $pozosData = Pozo::query()
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                count(pozos.id) as cant_pozos, 
                STRFTIME("%m/%Y", pozos.created_at) as fecha
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('pozos.created_at', '>=', $fechaDesde)
            ->whereDate('pozos.created_at', '<=', $fechaHasta)
            ->groupBy('fecha')
            ->get()
            ->map(function ($value) {
                return (object) [
                    'fecha' => $value->fecha,
                    'cant_pozos' => $value->cant_pozos
                ];
            });

        $fechaDesde = now()->subMonths($period - 1)->startOfMonth();
        $fechaHasta = now()->subDays(1);

        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->month(1);


        return collect($dateRange)->map(function ($date) use ($pozosData) {
            $cant_pozos = 0;
            $fecha = $date->startOfMonth()->format('d/m/Y');

            if ($pozosData->contains('fecha', $date->format('m/Y'))) {
                $cant_pozos = $pozosData->firstWhere('fecha', $date->format('m/Y'))->cant_pozos;
            }

            return [
                'x' => $fecha,
                'y' => $cant_pozos
            ];
        });
    }

}
