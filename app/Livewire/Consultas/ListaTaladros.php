<?php

namespace App\Livewire\Consultas;

use Carbon\Carbon;
use App\Models\Taladro;
use Livewire\Component;
use App\Models\RegistroTaladro;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ListaTaladros extends Component
{
    public bool $showDetailSection = false;

    public Collection $registroTaladros;
    public $totalTaladrosByStatus;

    public RegistroTaladro $activeRegistroTaladro;
    public array $dates = [
        'latest' => null,
        'oldest' => null
    ];

    public function mount()
    {
        $this->registroTaladros = collect([]);

        $this->dates['latest'] = now()->subDays(1)->format('d/m/Y');
        $this->dates['oldest'] = is_null(RegistroTaladro::oldest()->first())
            ? $this->dates['latest']
            : RegistroTaladro::oldest()->first()->created_at->format('d/m/Y');
    }

    public function render()
    {
        $this->loadViewData();

        return view('livewire.consultas.lista-taladros')->layout('layouts.app');
    }

    private function loadViewData(): void
    {
        $latestDate = Carbon::createFromFormat('d/m/Y', $this->dates['latest'])->endOfDay();

        $this->checkIfNoRegistroTaladros($latestDate);

        $this->registroTaladros = $this->getRegistroTaladros($latestDate);

        $this->totalTaladrosByStatus = $this->getTotalTaladrosByStatus($latestDate);
    }

    private function checkIfNoRegistroTaladros(Carbon $date): void
    {
        $cantRegistrosExistentes = RegistroTaladro::query()
            ->whereDate('created_at', $date)
            ->get();

        if ($cantRegistrosExistentes->isEmpty()) {
            $totalTaladros = Taladro::query()
                ->whereDate('created_at', '<=', $date)
                ->count();

            $this->totalTaladrosByStatus = (object) [
                'total_taladros' => $totalTaladros,
                'total_taladros_activos' => 0,
                'total_taladros_inactivos' => 0
            ];

            return;
        }
    }

    private function getTotalTaladrosByStatus(Carbon $date): object
    {
        return DB::table('registro_taladros', as: 'rt')
            ->join('taladros', 'rt.taladro_id', '=', 'taladros.id')
            ->selectRaw('
                COUNT(taladros.id) as total_taladros,
                COUNT(CASE WHEN rt.is_active = 1 THEN 1 END) as total_taladros_activos,
                COUNT(CASE WHEN rt.is_active = 0 THEN 1 END) as total_taladros_inactivos
            ')
            ->whereDate('rt.created_at', $date)
            ->get()
            ->first();
    }

    private function getRegistroTaladros(Carbon $date): Collection
    {
        return DB::table('registro_taladros', as: 'rt')
            ->join('taladros as tal', 'rt.taladro_id', '=', 'tal.id')
            ->join('macollas as mac', 'rt.macolla_id', '=', 'mac.id')
            ->join('distritos as dis', 'mac.distrito_id', '=', 'dis.id')
            ->join('divisiones as div', 'dis.division_id', '=', 'div.id')
            ->selectRaw('
                tal.nombre as tal_nombre,
                div.nombre as div_nombre,
                dis.nombre as dis_nombre,
                mac.nombre as mac_nombre,
                rt.*
            ')
            ->whereDate('rt.created_at', $date)
            ->orderBy('tal.nombre')
            ->get();
    }
}
