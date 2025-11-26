<?php

namespace App\Livewire\Reportes;

use Carbon\Carbon;
use App\Models\Pozo;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Collection;
use Asantibanez\LivewireCharts\Models\ColumnChartModel;


class ReportePozosRehabilitados extends Component
{
    public array $tiposGrafico = [
        ['title' => 'Línea', 'value' => 'line'],
        ['title' => 'Barras', 'value' => 'bar'],
    ];

    public $refreshTime = '300s'; //segundos de refresh 5 min
    public int $days = 7;
    public string $chartType = 'line';

    public $startDate;
    public $endDate;

    public function render()
    {

        $chartData = $this->generateChartData(useDays: $this->days);

        // $columnChartModel = (new ColumnChartModel);
        // foreach ($chartData as $cd) {
        //     $columnChartModel->addColumn($cd['x'], $cd['y'], '#90cdf4');
        // }

        // dd($chartData);
        return view('livewire.reportes.reporte-pozos-rehabilitados', [
            'chartData' => $chartData,
            // 'columnChartModel' => $columnChartModel
        ]);
    }

    public function updatedDays(): void
    {
        $this->updateChart();
    }

    public function updatedChartType(): void
    {
        $this->updateChart();
    }

    #[On('refreshChart')]
    public function updateChart(): void
    {
        $chartData = $this->generateChartData(useDays: $this->days);
        $this->dispatch(
            'updateChart',
            chartType: $this->chartType,
            chartData: $chartData
        );
    }

    private function generateChartData(int $useDays = 7): Collection
    {
        $chartData = Pozo::query()
            ->selectRaw('count(id) as cant_pozos, created_at')
            ->whereDate('created_at', '>=', Carbon::createFromFormat('d-m-Y', '21-06-2024')->subDays($useDays))
            ->groupBy('created_at')
            // ->groupBy(DB::raw('Date(created_at)'))
            ->get()
            ->map(function ($value) {
                return [
                    'x' => $value->created_at->format('d-m-Y'),
                    'y' => $value->cant_pozos
                ];
            });

        // dd($chartData);
        return $chartData;
    }
}
