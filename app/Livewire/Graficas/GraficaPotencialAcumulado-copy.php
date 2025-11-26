<?php

namespace App\Livewire\Graficas;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Distrito;
use Carbon\CarbonPeriod;
use Livewire\Attributes\On;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\CustomHelpers\TipoFechaConverter;

class GraficaPotencialAcumulado extends Component
{

    public array $tiposGrafico = [
        ['title' => 'Líneas', 'value' => 'line'],
        ['title' => 'Barras', 'value' => 'bar'],
    ];
    public string $chartType;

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

    public function mount()
    {
        $this->period = $this->tiposFecha[0]['value'];
        $this->chartType = $this->tiposGrafico[0]['value'];

        foreach (Distrito::all() as $dis) {
            $this->tiposAreaProd[] = [
                'title' => $dis->nombre,
                'value' => $dis->id
            ];
        }
    }

    public function render()
    {
        return view('livewire.graficas.grafica-potencial-acumulado', [
            'chartData' => $this->generateChartData(usePeriod: $this->period)
        ])->layout('layouts.app');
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

    public function updatedPotencialType(): void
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

        $registroPozoData = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                rp.created_at as fecha,
                SUM(rp.potencial_acumulado) as total_pot_acumulado
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('rp.created_at', '>=', $fechaDesde)
            ->whereDate('rp.created_at', '<=', $fechaHasta)
            ->where('rp.is_active', true)
            ->groupBy('fecha')
            ->get()
            ->map(function ($value) {
                return (object) [
                    'fecha' => Carbon::parse($value->fecha)->format('d/m/Y'),
                    'total_pot_acumulado' => $value->total_pot_acumulado
                ];
            });


        $fechaDesde = now()->subDays($period);
        $fechaHasta = now()->subDays(1);
        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->days(1);

        return collect($dateRange)->map(function ($date) use ($registroPozoData) {
            $total_pot_acumulado = 0;
            $fecha = $date->format('d/m/Y');
            if ($registroPozoData->contains('fecha', $fecha)) {
                $total_pot_acumulado = $registroPozoData->firstWhere('fecha', $fecha)->total_pot_acumulado;
            }

            return [
                'x' => $fecha,
                'y' => $total_pot_acumulado / 1000 // MBND
            ];
        });
    }

    private function getDataInWeeks(string $usePeriod)
    {
        $period = TipoFechaConverter::getPeriod($usePeriod);
        $fechaDesde = now()->startOfDay()->subWeeks($period);

        $fechaDesde = now()->subWeeks($period)->startOfDay();
        $fechaHasta = now()->subDays(1)->endOfDay();

        $registroPozoData = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                STRFTIME("%W", rp.created_at) as weekNumber,
                SUM(rp.potencial_acumulado) as total_pot_acumulado
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('rp.created_at', '>=', $fechaDesde)
            ->whereDate('rp.created_at', '<=', $fechaHasta)
            ->groupBy('weekNumber')
            ->get()
            ->map(function ($value) {
                return (object) [
                    'weekNumber' => $value->weekNumber,
                    'total_pot_acumulado' => $value->total_pot_acumulado
                ];
            });


        $fechaDesde = now()->subWeeks($period - 1)->startOfWeek();
        $fechaHasta = now()->subDays(1);

        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->weeks(1);


        return collect($dateRange)->map(function ($date) use ($registroPozoData) {
            $total_pot_acumulado = 0;
            $fecha = $fecha = $date->startOfWeek($date::MONDAY)->format('d/m/Y');

            if ($registroPozoData->contains('weekNumber', $date->week())) {
                $total_pot_acumulado = $registroPozoData->firstWhere('weekNumber', $date->week())->total_pot_acumulado;
            }

            return [
                'x' => $fecha,
                'y' => $total_pot_acumulado / 1000 // MBND
            ];
        });
    }

    private function getDataInMonths(string $usePeriod)
    {
        $period = TipoFechaConverter::getPeriod($usePeriod);

        $fechaDesde = now()->subMonths($period)->startOfDay();
        $fechaHasta = now()->subDays(1)->endOfDay();

        $registroPozoData = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                rp.created_at as fecha,
                SUM(rp.potencial_acumulado) as total_pot_acumulado
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('rp.created_at', '>=', $fechaDesde)
            ->whereDate('rp.created_at', '<=', $fechaHasta)
            ->groupBy('fecha')
            ->get()
            ->map(function ($value) {
                return (object) [
                    'fecha' => Carbon::parse($value->fecha)->format('m/Y'),
                    'total_pot_acumulado' => $value->total_pot_acumulado
                ];
            });

        $fechaDesde = now()->subMonths($period - 1)->startOfMonth();
        $fechaHasta = now()->subDays(1);

        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->month(1);

        return collect($dateRange)->map(function ($date) use ($registroPozoData) {
            $total_pot_acumulado = 0;
            $fecha = $date->startOfMonth()->format('d/m/Y');

            if ($registroPozoData->contains('fecha', $date->format('m/Y'))) {
                $total_pot_acumulado = $registroPozoData->firstWhere('fecha', $date->format('m/Y'))->total_pot_acumulado;
            }

            return [
                'x' => $fecha,
                'y' => $total_pot_acumulado / 1000 // MBND
            ];
        });
    }
}
