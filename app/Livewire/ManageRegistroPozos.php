<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\Pozo;
use App\Models\Macolla;
use Livewire\Component;
use App\Models\Distrito;
use App\Models\Division;
use Livewire\Attributes\On;
use App\Models\RegistroPozo;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class ManageRegistroPozos extends Component
{
    use LivewireAlert;

    public bool $showCreateEditSection = false;

    public ?RegistroPozo $activeRegistroPozo;
    public ?Pozo $activePozo;
    public string $date;
    public string $creator;

    public array $dates = [
        'latest' => null,
        'oldest' => null
    ];

    // public Collection $divisiones;
    // public Collection $distritos;
    // public Collection $macollas;
    // public Collection $pozos;

    public $selectedDivision;
    public $selectedDistrito;
    public $selectedMacolla;
    public $selectedPozo;

    public function mount()
    {
        // $this->divisiones = Division::orderBy('nombre')->get();
        // $this->distritos = Distrito::orderBy('nombre')->get();
        // $this->macollas = Macolla::orderBy('nombre')->get();
        // $this->pozos = Pozo::orderBy('nombre')->get();

        $this->activeRegistroPozo = RegistroPozo::make();
        $this->activePozo = Pozo::make();
        $this->registeredPozos = collect([]);

        $this->dates['latest'] = now()->format(env('GLOBAL_QUERY_FORMAT_DATE'));
        $this->dates['oldest'] = is_null(RegistroPozo::oldest()->first())
            ? $this->dates['latest']
            : RegistroPozo::oldest()->first()->created_at->format(env('GLOBAL_QUERY_FORMAT_DATE'));

    }

    public function render()
    {
        return view('livewire.registro-pozos.manage-registro-pozos')
            ->layout('layouts.app');
    }

    public function createEdit(Pozo $pozo)
    {
        $this->resetValidation();
        $this->activePozo = $pozo;

        $queryDate = Carbon::createFromFormat(env('GLOBAL_QUERY_FORMAT_DATE'), $this->dates['latest'])->endOfDay();
        $this->activeRegistroPozo = RegistroPozo::query()
            ->where('pozo_id', $this->activePozo->id)
            ->whereDate('created_at', $queryDate)
            ->first();

        $this->date = $this->dates['latest'];
        if ($this->activeRegistroPozo) {
            $this->creator = $this->activeRegistroPozo->creator->fullName();
        } else {
            $this->activeRegistroPozo = RegistroPozo::make();
            $this->creator = auth()->user()->fullName();
        }

        $this->showCreateEditSection = true;
    }

    public function confirmationMSG()
    {
        $this->confirm('Está seguro de los datos ingresados?', [
            'showConfirmButton' => true,
            'confirmButtonText' => 'Si',
            'showCancelButton' => true,
            'cancelButtonText' => 'No',
            'onConfirmed' => 'confirmed'
        ]);
    }

    #[On('confirmed')]
    public function storeUpdate()
    {
        $this->validate();

        $alertMessage = $this->activeRegistroPozo->id
            ? 'Registro modificado.'
            : 'Registro creado.';

        $this->activeRegistroPozo->pozo_id = $this->activePozo->id;
        $this->activeRegistroPozo->created_at = $this->activeRegistroPozo->formatedDateToCreatedAt($this->dates['latest']);

        $this->activeRegistroPozo->save();

        $this->showCreateEditSection = false;
        $this->alert(type: 'success', message: $alertMessage);
    }

    ///////////  variables computed ///////
    #[Computed]
    public function queryDate(): Carbon
    {
        return Carbon::createFromFormat(
            env('GLOBAL_QUERY_FORMAT_DATE'),
            $this->dates['latest']
        )->endOfDay();
    }

    #[Computed]
    public function registeredPozos()
    {
        if ($this->pozos) {
            // $queryDate = Carbon::createFromFormat(env('GLOBAL_QUERY_FORMAT_DATE'), $this->dates['latest'])->endOfDay();
            $pozosByMacolla = Pozo::query()
                ->where('macolla_id', $this->selectedMacolla)
                ->whereDate('created_at', '<=', $this->queryDate)
                ->pluck('id');


            return DB::table('registro_pozos', as: 'rp')
                ->join('pozos', 'rp.pozo_id', '=', 'pozos.id')
                ->whereIn('rp.pozo_id', $pozosByMacolla)
                ->whereDate('rp.created_at', $this->queryDate)
                ->whereDate('pozos.created_at', '<=', $this->queryDate)
                ->pluck('rp.pozo_id');
        }

        return collect([]);
    }

    #[Computed]
    public function divisiones()
    {
        $data = Division::query()
            ->orderBy('nombre')
            ->get();

        return $data;
    }

    #[Computed]
    public function distritos()
    {
        $data = collect([]);

        if ($this->selectedDivision) {
            $data = Distrito::query()
                ->where('division_id', $this->selectedDivision)
                ->orderBy('nombre')
                ->get();
        }

        return $data;
    }

    #[Computed]
    public function macollas()
    {
        $data = collect([]);

        if ($this->selectedDistrito) {
            $data = Macolla::query()
                ->where('distrito_id', $this->selectedDistrito)
                ->orderBy('nombre')
                ->get();
        }

        return $data;
    }

    #[Computed]
    public function pozos()
    {
        $data = collect([]);

        if ($this->selectedMacolla) {
            $data = Pozo::query()
                ->where('macolla_id', $this->selectedMacolla)
                ->whereDate('created_at', '<=', $this->queryDate)
                ->orderBy('nombre')
                ->get();
        }

        return $data;
    }
    /////////   hooks    //////////
    // public function updatedDates()
    // {
    //     $this->reset('selectedDivision', 'selectedDistrito', 'selectedMacolla');
    // }

    public function updatedSelectedDivision()
    {
        $this->reset('selectedDistrito', 'selectedMacolla');
    }

    public function updatedSelectedDistrito()
    {
        $this->reset('selectedMacolla');
    }

    public function rules()
    {
        return [
            'activeRegistroPozo.is_active' => ['required', 'boolean'],
            'activeRegistroPozo.observacion' => ['exclude_if:activeRegistroPozo.is_active,true', 'required', 'string', 'min:3'],
            'activeRegistroPozo.potencial_diario' => ['required', 'integer', 'min:0'],
            'activeRegistroPozo.potencial_acumulado' => ['required', 'integer', 'min:0'],

            'activePozo.nombre' => [],
        ];
    }
}
