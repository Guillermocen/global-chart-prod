<?php

namespace App\Livewire\Consultas;

use Carbon\Carbon;
use App\Models\Pozo;
use App\Models\Macolla;
use Livewire\Component;
use App\Models\PiezasPozo;
use App\Models\RegistroPozo;
use Livewire\WithPagination;
use App\Models\RegistroServicio;
use Livewire\Attributes\Computed;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\WithoutUrlPagination;
use App\Livewire\Traits\WithSorting;

class DetalleMacolla extends Component
{
    use WithPagination, WithoutUrlPagination, WithSorting;

    public ?string $showActiveSection = 'main';

    public $dates = [
        'latest' => null
    ];
    public $queryDate;

    public Macolla $macolla;
    public Collection $registroPozos;
    public Pozo $activePozo;

    public object $totalPotencial;
    public object $totalPozosByStatus;
    public object $ubicacionMac;


    public function mount(Macolla $macolla, $date)
    {
        $this->macolla = $macolla;
        $this->activePozo = Pozo::make();

        $this->dates['latest'] = Carbon::createFromFormat('d-m-Y', $date)->format(env('GLOBAL_QUERY_FORMAT_DATE'));
        $this->queryDate = Carbon::createFromFormat(env('GLOBAL_QUERY_FORMAT_DATE'), $this->dates['latest'])->endOfDay();

        $this->ubicacionMac = (object) [
            'division' => $this->macolla->distrito->division->nombre,
            'distrito' => $this->macolla->distrito->nombre
        ];

    }

    public function render()
    {
        $this->loadViewData();

        return view('livewire.consultas.detalle-macolla.detalle-macolla')->layout('layouts.app');
    }

    public function viewDetallePozo(Pozo $pozo)
    {
        $this->activePozo = $pozo;
        $this->showActiveSection = 'showDetallePozo';
    }

    public function viewServiciosPozo(Pozo $pozo)
    {
        $this->activePozo = $pozo;
        $this->showActiveSection = 'showServiciosPozo';
    }

    public function viewPiezasPozo(Pozo $pozo)
    {
        $this->activePozo = $pozo;
        // dd($this->historialPiezasPozo);
        $this->showActiveSection = 'showPiezasPozo';
    }


    #[Computed]
    public function pozos()
    {
        return Pozo::query()
            ->where('macolla_id', $this->macolla->id)
            ->orderBy('nombre')
            ->paginate(8);
    }

    #[Computed]
    public function serviciosPozo()
    {
        if ($this->activePozo->id) {
            return RegistroServicio::query()
                ->where('pozo_id', $this->activePozo->id)
                ->orderBy('fecha_inicio', 'desc')
                ->paginate(8);
        }

        return collect([]);
    }

    #[Computed]
    public function historialPiezasPozo()
    {
        if ($this->activePozo->id) {
            return PiezasPozo::query()
                ->where('pozo_id', $this->activePozo->id)
                ->orderByRaw('
                    (CASE WHEN fecha_averia IS NULL THEN 1 ELSE 0 END) DESC, 
                    fecha_averia DESC 
                ')
                ->paginate(8);
        }

        return collect([]);
    }

    private function loadViewData(): void
    {
        $this->totalPotencial = $this->getTotalPotenciales($this->queryDate, $this->macolla->id);
        $this->totalPozosByStatus = $this->getTotalPozosByStatus($this->queryDate, $this->macolla->id);


        $this->registroPozos = $this->getRegistroPozos();
    }

    private function getTotalPozosByStatus(Carbon $date, int $macollaId): object
    {
        $queryPozosByStatus = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->selectRaw('
                    COUNT(pozos.id) as total_poz_rehabilitados,
                    COUNT(CASE WHEN rp.is_active = 1 THEN 1 END) as total_poz_activos,
                    COUNT(CASE WHEN rp.is_active = 0 THEN 1 END) as total_poz_inactivos
            ')
            ->where('macolla_id', $macollaId)
            ->whereDate('rp.created_at', $date)
            ->whereDate('pozos.created_at', '<=', $date)
            ->groupBy('pozos.macolla_id')
            ->first();

        if (is_null($queryPozosByStatus)) {
            $queryPozosByStatus = (object) [
                'total_poz_rehabilitados' => Pozo::where('macolla_id', $macollaId)->get()->count(),
                'total_poz_activos' => 0,
                'total_poz_inactivos' => 0,
            ];
        }

        return $queryPozosByStatus;
    }

    private function getTotalPotenciales(Carbon $date, int $macollaId)
    {
        return (object) [
            'diario' => $this->getTotalPotencialDiario($date, $macollaId)->total_pot_diario,
            'acumulado' => $this->getTotalPotencialAcumulado($date, $macollaId)->total_pot_acumulado,
        ];
    }

    private function getTotalPotencialDiario(Carbon $date, int $macollaId): object
    {
        return DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->selectRaw('SUM(rp.potencial_diario) as total_pot_diario')
            ->where('rp.is_active', true)
            ->where('pozos.macolla_id', $macollaId)
            ->whereDate('rp.created_at', $date)
            ->whereDate('pozos.created_at', '<=', $date)
            ->first();
    }

    private function getTotalPotencialAcumulado(Carbon $date, int $macollaId): object
    {
        return DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->selectRaw('SUM(rp.potencial_acumulado) as total_pot_acumulado')
            ->where('pozos.macolla_id', $macollaId)
            ->whereDate('pozos.created_at', '<=', $date)
            ->whereDate('pozos.created_at', '<=', $date)
            ->first();
    }

    private function getRegistroPozos()
    {
        return RegistroPozo::query()
            ->whereRelation('pozo', 'macolla_id', $this->macolla->id)
            ->whereDate('created_at', $this->queryDate)
            ->get();
    }
}
