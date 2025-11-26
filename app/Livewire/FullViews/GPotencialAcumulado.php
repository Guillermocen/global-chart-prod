<?php

namespace App\Livewire\fullViews;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Distrito;
use Carbon\CarbonPeriod;
use Livewire\Attributes\On;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\CustomHelpers\TipoFechaConverter;

class GPotencialAcumulado extends Component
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

    public function mount()
    {
        $this->period = $this->tipoFechas[0]['value'];
        $this->chartType = $this->tipoGraficos[0]['value'];

        foreach (Distrito::all() as $dis) {
            $this->tipoAreasProd[] = [
                'title' => $dis->nombre,
                'value' => $dis->id
            ];
        }
    }

    public function render()
    {
        return view('livewire.full-views.g-potencial-acumulado', [
            'chartData' => $this->generateChartData($this->period)
        ])->layout('components.layouts.fullViewApp');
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

    #[On('darkModeSwitchRefreshChart')]
    public function updateChart(): void
    {
        $this->dispatch(
            'refreshChart',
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

        $fechaDesde = now()->subDays($period)->addDays(1)->startOfDay();
        // $fechaHasta = now()->subDays(1)->endOfDay();
        $fechaHasta = now()->endOfDay();

        $registroPozoData = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                DATE_FORMAT(rp.created_at, "%d/%m/%Y") as fecha,
                SUM(rp.potencial_acumulado) as total_pot_acumulado
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('rp.created_at', '>=', $fechaDesde)
            ->whereDate('rp.created_at', '<=', $fechaHasta)
            ->where('rp.is_active', true)
            ->groupBy('fecha')
            ->get();
        // ->map(function ($value) {
        //     return (object) [
        //         'fecha' => Carbon::parse($value->fecha)->format(env('GLOBAL_QUERY_FORMAT_DATE')),
        //         'total_pot_acumulado' => $value->total_pot_acumulado
        //     ];
        // });


        $fechaDesde = now()->subDays($period)->addDays(1);
        // $fechaHasta = now()->subDays(1);
        $fechaHasta = now();
        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->days(1);

        return collect($dateRange)->map(function ($date) use ($registroPozoData) {
            $total_pot_acumulado = 0;
            $fecha = $date->format(env('GLOBAL_QUERY_FORMAT_DATE'));
            if ($registroPozoData->contains('fecha', $fecha)) {
                $total_pot_acumulado = $registroPozoData->firstWhere('fecha', $fecha)->total_pot_acumulado;
            }

            return [
                'x' => $fecha,
                'y' => $total_pot_acumulado
            ];
        });
    }

    private function getDataInWeeks(string $usePeriod)
    {
        $period = TipoFechaConverter::getPeriod($usePeriod);
        $fechaDesde = now()->startOfDay()->subWeeks($period);

        $fechaDesde = now()->subWeeks($period)->startOfDay();
        // $fechaHasta = now()->subDays(1)->endOfDay();
        $fechaHasta = now()->endOfDay();

        $registroPozoData = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                DATE_FORMAT(rp.created_at, "%v") as weekNumber,
                SUM(rp.potencial_acumulado) as total_pot_acumulado
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('rp.created_at', '>=', $fechaDesde)
            ->whereDate('rp.created_at', '<=', $fechaHasta)
            ->groupBy('weekNumber')
            ->get();
        // ->map(function ($value) {
        //     return (object) [
        //         'weekNumber' => $value->weekNumber,
        //         'total_pot_acumulado' => $value->total_pot_acumulado
        //     ];
        // });


        $fechaDesde = now()->subWeeks($period - 1)->startOfWeek();
        // $fechaHasta = now()->subDays(1);
        $fechaHasta = now();

        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->weeks(1);


        return collect($dateRange)->map(function ($date) use ($registroPozoData) {
            $total_pot_acumulado = 0;
            $fecha = $fecha = $date->startOfWeek($date::MONDAY)->format(env('GLOBAL_QUERY_FORMAT_DATE'));

            if ($registroPozoData->contains('weekNumber', $date->week())) {
                $total_pot_acumulado = $registroPozoData->firstWhere('weekNumber', $date->week())->total_pot_acumulado;
            }

            return [
                'x' => $fecha,
                'y' => $total_pot_acumulado
            ];
        });
    }

    private function getDataInMonths(string $usePeriod)
    {
        $period = TipoFechaConverter::getPeriod($usePeriod);

        $fechaDesde = now()->subMonths($period)->startOfDay();
        // $fechaHasta = now()->subDays(1)->endOfDay();
        $fechaHasta = now()->endOfDay();

        $registroPozoData = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->selectRaw('
                DATE_FORMAT(rp.created_at, "%m/%Y") as fecha,
                SUM(rp.potencial_acumulado) as total_pot_acumulado
            ')
            ->when($this->areaProd, function ($query) {
                return $query->where('distrito_id', $this->areaProd);
            })
            ->whereDate('rp.created_at', '>=', $fechaDesde)
            ->whereDate('rp.created_at', '<=', $fechaHasta)
            ->groupBy('fecha')
            ->get();
        // ->map(function ($value) {
        //     return (object) [
        //         'fecha' => Carbon::parse($value->fecha)->format(env('GLOBAL_QUERY_FORMAT_DATE_MONTH')),
        //         'total_pot_acumulado' => $value->total_pot_acumulado
        //     ];
        // });

        $fechaDesde = now()->subMonths($period - 1)->startOfMonth();
        // $fechaHasta = now()->subDays(1);
        $fechaHasta = now();

        $dateRange = CarbonPeriod::since($fechaDesde)
            ->until($fechaHasta)
            ->month(1);

        return collect($dateRange)->map(function ($date) use ($registroPozoData) {
            $total_pot_acumulado = 0;
            $fecha = $date->startOfMonth()->format(env('GLOBAL_QUERY_FORMAT_DATE'));

            if ($registroPozoData->contains('fecha', $date->format(env('GLOBAL_QUERY_FORMAT_DATE_MONTH')))) {
                $total_pot_acumulado = $registroPozoData->firstWhere('fecha', $date->format(env('GLOBAL_QUERY_FORMAT_DATE_MONTH')))->total_pot_acumulado;
            }

            return [
                'x' => $fecha,
                'y' => $total_pot_acumulado
            ];
        });
    }
}
