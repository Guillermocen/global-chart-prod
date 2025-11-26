<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\Pozo;
use App\Models\Macolla;
use Livewire\Component;
use App\Models\Distrito;
use App\Models\Division;
use App\Models\Servicio;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use App\Models\RegistroServicio;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Illuminate\Support\Collection;
use Livewire\WithoutUrlPagination;
use App\Livewire\Traits\WithSorting;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class ManageRegistroServicios extends Component
{
    use WithPagination, WithoutUrlPagination, WithSorting, LivewireAlert;

    public bool $showCreateEditSection = false;
    public $creator;
    public $date;

    public Collection $divisiones;
    public Collection $distritos;
    public Collection $macollas;
    public Collection $pozos;
    public Collection $tipoServicios;

    public array $statusRegistroServicios = [
        ['title' => 'Activo', 'value' => true],
        ['title' => 'Finalizado', 'value' => false],
    ];
    public $selectedStatusRegistroServicio;

    #[Validate(as: 'division')]
    public $selectedDivision;
    #[Validate(as: 'distrito')]
    public $selectedDistrito;
    #[Validate(as: 'macolla')]
    public $selectedMacolla;
    #[Validate(as: 'pozo')]
    public $selectedPozo;
    #[Validate(as: 'tipo de servicio')]
    public $selectedTipoServicio;

    public RegistroServicio $activeRegistroServicio;

    public array $dates = [];
    public bool $estaFinalizado = false;

    public function mount()
    {
        $this->divisiones = Division::orderBy('nombre')->get();
        $this->distritos = Distrito::orderBy('nombre')->get();
        $this->macollas = Macolla::orderBy('nombre')->get();
        $this->pozos = Pozo::orderBy('nombre')->get();
        $this->tipoServicios = Servicio::orderBy('nombre')->get();

        $this->activeRegistroServicio = RegistroServicio::make();

        $this->dates = [
            'fechaInicio' => now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME')),
            'fechaFin' => null
        ];

        $this->selectedStatusRegistroServicio = $this->statusRegistroServicios[0]['value'];
    }

    public function render()
    {
        return view('livewire.registro-servicios.manage-registro-servicios')
            ->layout('layouts.app');
    }

    public function createEdit(RegistroServicio $registroServicio)
    {
        $this->resetValidation();
        $this->reset([
            'estaFinalizado',
            'selectedDivision',
            'selectedDistrito',
            'selectedMacolla',
            'selectedPozo',
            'selectedTipoServicio'
        ]);

        $this->dates['fechaInicio'] = now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME'));
        $this->activeRegistroServicio = $registroServicio;


        if ($this->activeRegistroServicio->id) {
            $this->creator = $this->activeRegistroServicio->creator->fullName();
            $this->date = $this->activeRegistroServicio->created_at;

            $this->dates['fechaInicio'] = $this->activeRegistroServicio->fecha_inicio->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME'));
            $this->dates['fechaFin'] = null;
            if ($this->activeRegistroServicio->fecha_fin) {
                $this->dates['fechaFin'] = $this->activeRegistroServicio->fecha_fin->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME'));
                $this->estaFinalizado = true;
            }


            $this->selectedTipoServicio = $this->activeRegistroServicio->servicio_id;
            $this->selectedPozo = $this->activeRegistroServicio->pozo_id;
            $this->selectedMacolla = Pozo::find($this->selectedPozo)->macolla_id;
            $this->selectedDistrito = Macolla::find($this->selectedMacolla)->distrito_id;
            $this->selectedDivision = Distrito::find($this->selectedDistrito)->division_id;
        } else {
            $this->activeRegistroPozo = RegistroServicio::make();
            $this->creator = auth()->user()->fullName();
            $this->date = now()->format('d/m/Y');
            $this->dates = [
                'fechaInicio' => now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME')),
                'fechaFin' => null
            ];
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

        $alertMessage = $this->activeRegistroServicio->id
            ? 'Registro modificado.'
            : 'Registro creado.';


        $this->activeRegistroServicio->pozo_id = $this->selectedPozo;
        $this->activeRegistroServicio->servicio_id = $this->selectedTipoServicio;

        $this->activeRegistroServicio->fecha_inicio = Carbon::createFromFormat(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME'), $this->dates['fechaInicio']);
        if ($this->estaFinalizado) {
            $this->activeRegistroServicio->fecha_fin = Carbon::createFromFormat(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME'), $this->dates['fechaFin']);
        }

        // dd($this->activeRegistroServicio);

        $this->activeRegistroServicio->save();

        $this->showCreateEditSection = false;
        $this->alert(type: 'success', message: $alertMessage);
    }

    public function confirmDeleteMSG()
    {
        $this->confirm('Está seguro de eliminar el registro?', [
            'showConfirmButton' => true,
            'confirmButtonText' => 'Si',
            'showCancelButton' => true,
            'cancelButtonText' => 'No',
            'onConfirmed' => 'confirmedDelete'
        ]);
    }

    #[On('confirmedDelete')]
    public function destroy()
    {
        RegistroServicio::destroy($this->activeRegistroServicio->id);
        $this->activeRegistroServicio = RegistroServicio::make();

        $this->showCreateEditSection = false;
        $this->alert(type: 'success', message: 'Registro eliminado exitosamente.');
    }

    //////////////// computed /////////
    #[Computed]
    public function registroServicios()
    {
        return RegistroServicio::query()
            ->when($this->selectedStatusRegistroServicio, function ($query) {
                return $query->whereNull('fecha_fin');
            })
            ->when(!$this->selectedStatusRegistroServicio, function ($query) {
                return $query->whereNotNull('fecha_fin');
            })
            // ->orderByRaw('
            //     (CASE WHEN fecha_fin IS NULL THEN 1 ELSE 0 END) DESC, 
            //     fecha_fin DESC 
            // ')
            ->paginate(10);
    }
    //////////// hooks ///////////////////
    public function UpdatedDates($value, $key)
    {
        if ($key == 'fechaInicio') {
            $this->dates['fechaFin'] = null;
        }
    }

    public function UpdatedestaFinalizado($value)
    {
        if ($value == false) {
            $this->dates['fechaFin'] = null;
        }
    }

    public function rules()
    {
        return [
            'selectedDivision' => ['required'],
            'selectedDistrito' => ['required'],
            'selectedMacolla' => ['required'],
            'selectedPozo' => ['required'],
            'selectedTipoServicio' => ['required'],

            'dates.fechaInicio' => ['required'],
            'estaFinalizado' => ['required'],
            'dates.fechaFin' => ['exclude_if:estaFinalizado,false', 'required'],

            'activeRegistroServicio.observacion' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'dates.fechaFin.required' => 'El campo fecha fin es obligatorio.'
        ];
    }
}
