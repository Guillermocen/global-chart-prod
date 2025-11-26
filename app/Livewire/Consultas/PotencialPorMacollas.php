<?php

namespace App\Livewire\Consultas;

use Carbon\Carbon;
use App\Models\Pozo;
use App\Models\Macolla;
use Livewire\Component;
use App\Models\Distrito;
use App\Models\Division;
use App\Models\PrecioBrent;
use App\Models\RegistroPozo;
use Livewire\Attributes\Computed;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\CustomHelpers\BrentOilPrice;
use Illuminate\Support\Number;

class PotencialPorMacollas extends Component
{
    public bool $showDetailSection = false;

    public Collection $divisiones;
    public Collection $distritos;

    public Collection $pozos;

    public $selectedDivision;
    public $selectedDistrito;

    public array $dates = [
        'latest' => null,
        'former' => null,
        'oldest' => null
    ];

    public Collection $latestTotalPot_ByMac;
    public Collection $formerTotalPot_ByMac;
    public Collection $totalPozosStatusByMac;

    public array $countDivDisMacPoz;
    public object $totalPotencial;
    public object $totalPozosByStatus;

    public Macolla $activeMacolla;
    public $listInactivePozosByMacolla;

    public $brentPrice;

    public function mount()
    {
        $this->divisiones = Division::orderBy('nombre')->get();
        $this->distritos = Distrito::orderBy('nombre')->get();

        // $this->macollas = Macolla::orderBy('nombre')->get();
        $this->pozos = Pozo::orderBy('nombre')->get();

        $this->countDivDisMacPoz = [
            'divisiones' => $this->divisiones->count(),
            'distritos' => $this->distritos->count(),
            // 'macollas' => $this->macollas->count(),
            'macollas' => Macolla::count(),
            'pozos' => $this->pozos->count()
        ];

        $this->activeMacolla = Macolla::make();
        $this->listInactivePozosByMacolla = [];

        $this->dates['latest'] = now()->format('d/m/Y');
        $this->dates['former'] = now()->subDays(1)->format('d/m/Y');

        $this->dates['oldest'] = is_null(RegistroPozo::oldest()->first())
            ? $this->dates['latest']
            : RegistroPozo::oldest()->first()->created_at->format('d/m/Y');

    }

    public function render()
    {
        $this->loadViewData();

        // $this->checkLastBrentPriceSampleDate();

        $this->js('$wire.checkLastBrentPriceSampleDate()');

        return view('livewire.consultas.potencial-por-macollas')
            ->layout('layouts.app');
    }

    public function showDetailMacolla(Macolla $macolla)
    {
        $this->redirectRoute('detalle-macolla', [
            'macolla' => $macolla->id,
            'date' => Carbon::createFromFormat(
                env('GLOBAL_QUERY_FORMAT_DATE'),
                $this->dates['latest']
            )->format('d-m-Y')
        ]);

        return;
    }

    ///// hooks /////

    public function updatedFecha()
    {
        $this->dates['latest'] = $this->fecha;
        $this->dates['former'] = Carbon::createFromFormat(
            env('GLOBAL_QUERY_FORMAT_DATE'),
            $this->fecha
        )->subDays(1)
            ->format(env('GLOBAL_QUERY_FORMAT_DATE'));
    }
    public function updatedSelectedDivision()
    {
        $this->reset('selectedDistrito');
    }
    //////////
    /// computed ////////
    #[Computed]
    public function nombreDivisiones()
    {
        return Division::query()
            ->when($this->selectedDivision, function ($query) {
                // dd(Division::where('id', $this->selectedDivision)->get());
                return $query->where('id', $this->selectedDivision);
            })
            ->orderBy('nombre')
            ->get();
    }

    #[Computed]
    public function nombreDistritos()
    {
        return Distrito::query()
            ->when($this->selectedDistrito, function ($query) {
                return $query->where('id', $this->selectedDistrito);
            })
            ->orderBy('nombre')
            ->get();
    }

    #[Computed]
    public function macollas()
    {
        if ($this->selectedDivision || $this->selectedDistrito) {

        }
        return Macolla::query()
            ->join('distritos', 'macollas.distrito_id', '=', 'distritos.id')
            ->join('divisiones', 'distritos.division_id', '=', 'divisiones.id')
            ->select('macollas.*')
            ->when($this->selectedDistrito, function ($query) {
                return $query->where('distritos.id', $this->selectedDistrito);
            })
            ->when($this->selectedDivision, function ($query) {
                return $query->where('divisiones.id', $this->selectedDivision);
            })
            ->orderBy('nombre')->get();
    }
    /////////////////////////
    ////// private functions /////

    private function loadViewData(): void
    {

        $latestDate = Carbon::createFromFormat(
            env('GLOBAL_QUERY_FORMAT_DATE'),
            $this->dates['latest']
        )->endOfDay();

        $cantRegistrosExistentes = RegistroPozo::query()
            ->whereDate('created_at', $latestDate)
            ->get();

        if ($cantRegistrosExistentes->isEmpty()) {
            $this->totalPotencial = (object) [
                'diario' => 0,
                'acumulado' => $this->getTotalPotencialAcumulado($latestDate)->total_pot_acumulado,
            ];

            $this->totalPozosByStatus = (object) [
                'total_poz_activos' => 0,
                'total_poz_inactivos' => 0
            ];

            $this->latestTotalPot_ByMac = collect([]);

            // $this->latestRegistrosPozosByMacolla = collect([]);

            return;
        }

        $this->latestTotalPot_ByMac = $this->getTotalPotencialByMacolla($latestDate);
        $this->totalPozosStatusByMac = $this->getTotalPozosStatusByMacolla($latestDate);
        // dd($this->totalPozosStatusByMacolla);

        $formerDate = Carbon::createFromFormat(env('GLOBAL_QUERY_FORMAT_DATE'), $this->dates['former'])->endOfDay();
        $this->formerTotalPot_ByMac = $this->getTotalPotencialByMacolla($formerDate);



        $this->totalPotencial = (object) [
            'diario' => $this->getTotalPotencialDiario($latestDate)->total_pot_diario,
            'acumulado' => $this->getTotalPotencialAcumulado($latestDate)->total_pot_acumulado
        ];

        $this->totalPozosByStatus = $this->getTotalPozosByStatus($latestDate);
    }

    private function getTotalPotencialByMacolla(Carbon $date)
    {
        $queryTPDByMac = $this->getTotalPotencialDiarioByMacolla($date);
        $queryPAByMac = $this->getTotalPotencialAcumuladoByMacolla($date);

        return $this->macollas->map(function ($macolla) use ($queryTPDByMac, $queryPAByMac) {
            return (object) [
                'macolla_id' => $macolla->id,
                'total_pot_diario' => $queryTPDByMac->firstWhere('macolla_id', $macolla->id)->total_pot_diario,
                'total_pot_acumulado' => $queryPAByMac->firstWhere('macolla_id', $macolla->id)->total_pot_acumulado
            ];
        });
    }

    private function getTotalPotencialDiarioByMacolla(Carbon $date): Collection
    {
        $queryPotDiario = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->selectRaw('
                    pozos.macolla_id,
                    SUM(rp.potencial_diario) as total_pot_diario
            ')
            ->where('rp.is_active', true)
            ->whereDate('rp.created_at', $date)
            ->whereDate('pozos.created_at', '<=', $date)
            ->groupBy('pozos.macolla_id')
            ->get();

        return $this->macollas->map(function ($macolla) use ($queryPotDiario) {

            if ($queryPotDiario->where('macolla_id', $macolla->id)->isEmpty()) {
                return (object) [
                    'macolla_id' => $macolla->id,
                    'total_pot_diario' => 0,
                ];
            }

            return $queryPotDiario->firstWhere('macolla_id', $macolla->id);
        });
    }

    private function getTotalPotencialAcumuladoByMacolla(Carbon $date): Collection
    {
        $queryPotAcumulado = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->selectRaw('
                    pozos.macolla_id,
                    SUM(rp.potencial_acumulado) as total_pot_acumulado
            ')
            ->whereDate('rp.created_at', $date)
            ->whereDate('pozos.created_at', '<=', $date)
            ->groupBy('pozos.macolla_id')
            ->get();

        return $this->macollas->map(function ($macolla) use ($queryPotAcumulado) {

            if ($queryPotAcumulado->where('macolla_id', $macolla->id)->isEmpty()) {
                return (object) [
                    'macolla_id' => $macolla->id,
                    'total_pot_acumulado' => 0,
                ];
            }

            return $queryPotAcumulado->firstWhere('macolla_id', $macolla->id);
        });
    }

    private function getTotalPozosStatusByMacolla(Carbon $date): Collection
    {
        $queryPozosStatusByMac = DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->selectRaw('
                    pozos.macolla_id,
                    COUNT(pozos.id) as total_poz_rehabilitados,
                    COUNT(CASE WHEN rp.is_active = 1 THEN 1 END) as total_poz_activos,
                    COUNT(CASE WHEN rp.is_active = 0 THEN 1 END) as total_poz_inactivos
            ')
            ->whereDate('rp.created_at', $date)
            ->whereDate('pozos.created_at', '<=', $date)
            ->groupBy('pozos.macolla_id')
            ->get();

        return $this->macollas->map(function ($macolla) use ($queryPozosStatusByMac) {

            if ($queryPozosStatusByMac->where('macolla_id', $macolla->id)->isEmpty()) {
                return (object) [
                    'macolla_id' => $macolla->id,
                    'total_poz_rehabilitados' => 0,
                    'total_poz_activos' => 0,
                    'total_poz_inactivos' => 0
                ];
            }

            return $queryPozosStatusByMac->firstWhere('macolla_id', $macolla->id);
        });
    }

    private function getTotalPotencialDiario(Carbon $date): object
    {
        return DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->selectRaw('SUM(rp.potencial_diario) as total_pot_diario')
            ->where('rp.is_active', true)
            ->whereDate('rp.created_at', $date)
            ->whereDate('pozos.created_at', '<=', $date)
            ->get()
            ->first();
    }

    private function getTotalPotencialAcumulado(Carbon $date): object
    {
        return DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->selectRaw('SUM(rp.potencial_acumulado) as total_pot_acumulado')
            ->whereDate('rp.created_at', $date)
            ->whereDate('pozos.created_at', '<=', $date)
            ->get()
            ->first();
    }

    private function getTotalPozosByStatus(Carbon $latestDate): object
    {
        return DB::table('registro_pozos', as: 'rp')
            ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
            ->selectRaw('
                COUNT(CASE WHEN rp.is_active = 1 THEN 1 END) as total_poz_activos,
                COUNT(CASE WHEN rp.is_active = 0 THEN 1 END) as total_poz_inactivos
            ')
            ->whereDate('rp.created_at', $latestDate)
            ->first();
    }

    public function checkLastBrentPriceSampleDate(): void
    {
        $brentOilPrice = new BrentOilPrice;
        $checkIfLastSampleExpired = $brentOilPrice->checkIfLastSampleExpired(
            sampleDate: session('brentSampleDate'),
            interval: 15
        );

        if (is_null(session('brentSampleDate')) || $checkIfLastSampleExpired) {

            $brentPrice = $brentOilPrice->getFromWebPageByClassName(
                url: 'https://www.google.com/finance/quote/BZW00:NYMEX?sa=X&ved=2ahUKEwiq9OrgofyFAxW1lIQIHbvyBPEQ3ecFegQIFRAX',
                className: 'YMlKec fxKbKc'
            );

            $Brent = PrecioBrent::updateOrCreate(['id' => 1], [
                'valor' => $brentPrice,
                'updated_at' => now()
            ]);

            session()->put('brentSampleDate', $Brent->updated_at);
            session()->put('brentPrice', $Brent->valor);
        }

        $this->brentPrice = session()->get('brentPrice') ?? ' ';
        // return session()->get('brentPrice') ?? ' ';
    }
}
