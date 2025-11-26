<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\Pozo;
use App\Models\Macolla;
use App\Models\Taladro;
use Livewire\Component;
use App\Models\Distrito;
use App\Models\Division;
use Livewire\Attributes\On;
use App\Models\RegistroTaladro;
use Livewire\Attributes\Validate;
use Illuminate\Support\Collection;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class ManageRegistroTaladros extends Component
{
    use LivewireAlert;

    public bool $showCreateEditSection = false;

    public ?RegistroTaladro $activeRegistroTaladro;
    public string $date;
    public string $creator;

    public array $dates = [
        'latest' => null,
        'oldest' => null
    ];
    public $fechaCreacion;

    public Collection $taladros;
    public ?Taladro $activeTaladro;

    public Collection $divisiones;
    public Collection $distritos;
    public Collection $macollas;
    public Collection $pozos;

    #[Validate(as: 'division')]
    public $selectedDivision;
    #[Validate(as: 'distrito')]
    public $selectedDistrito;
    #[Validate(as: 'macolla')]
    public $selectedMacolla;

    public function mount()
    {
        $this->divisiones = Division::orderBy('nombre')->get();
        $this->distritos = Distrito::orderBy('nombre')->get();
        $this->macollas = Macolla::orderBy('nombre')->get();
        $this->pozos = Pozo::orderBy('nombre')->get();
        $this->taladros = Taladro::orderBy('nombre')->get();

        $this->activeRegistroTaladro = RegistroTaladro::make();
        $this->activeTaladro = Taladro::make();

        $this->dates['latest'] = now()->format('d/m/Y');
        $this->dates['oldest'] = is_null(RegistroTaladro::oldest()->first())
            ? $this->dates['latest']
            : RegistroTaladro::oldest()->first()->created_at->format('d/m/Y');
    }

    public function render()
    {
        $queryDate = Carbon::createFromFormat('d/m/Y', $this->dates['latest'])->endOfDay();
        $registeredTaladros = RegistroTaladro::query()
            ->whereDate('created_at', $queryDate)
            ->pluck('taladro_id');

        return view('livewire.registro-taladros.manage-registro-taladros', [
            'registeredTaladros' => $registeredTaladros
        ])->layout('layouts.app');
    }

    public function createEdit(Taladro $taladro)
    {
        $this->reset(['selectedDivision', 'selectedDistrito', 'selectedMacolla']);
        $this->resetValidation();

        $this->activeTaladro = $taladro;

        $queryDate = Carbon::createFromFormat('d/m/Y', $this->dates['latest'])->endOfDay();
        $this->activeRegistroTaladro = RegistroTaladro::query()
            ->where('taladro_id', $this->activeTaladro->id)
            ->whereDate('created_at', $queryDate)
            ->first();

        $this->date = $this->dates['latest'];
        if ($this->activeRegistroTaladro) {
            $this->creator = $this->activeRegistroTaladro->creator->fullName();

            $this->selectedMacolla = $this->activeRegistroTaladro->macolla_id;
            $this->selectedDistrito = $this->macollas->where('id', $this->selectedMacolla)->first()->distrito_id;
            $this->selectedDivision = $this->distritos->where('id', $this->selectedDistrito)->first()->division_id;
        } else {
            $this->activeRegistroTaladro = RegistroTaladro::make();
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

        $alertMessage = $this->activeRegistroTaladro->id
            ? 'Registro modificado.'
            : 'Registro creado.';

        if (!$this->activeRegistroTaladro->id) {
            $this->activeRegistroTaladro->macolla_id = $this->selectedMacolla;
            $this->activeRegistroTaladro->taladro_id = $this->activeTaladro->id;
        }

        $this->activeRegistroTaladro->created_at = $this->activeRegistroTaladro->formatedDateToCreatedAt($this->dates['latest']);

        $this->activeRegistroTaladro->save();

        $this->showCreateEditSection = false;
        $this->alert(type: 'success', message: $alertMessage);
    }

    /////////   hooks    //////////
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
            'selectedDivision' => ['required'],
            'selectedDistrito' => ['required'],
            'selectedMacolla' => ['required'],

            'activeRegistroTaladro.is_active' => ['required', 'boolean'],
            'activeRegistroTaladro.observacion' => ['required', 'string', 'min:3'],

            'activeTaladro.nombre' => [],
        ];
    }

}
