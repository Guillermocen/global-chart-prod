<?php

namespace App\Livewire\Consultas;

use App\Models\Pozo;
use App\Models\Macolla;
use Livewire\Component;
use App\Models\Distrito;
use App\Models\Division;
use App\Models\Servicio;
use Livewire\WithPagination;
use App\Models\RegistroServicio;
use Livewire\Attributes\Computed;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\WithoutUrlPagination;
use App\Livewire\Traits\WithSorting;

class ListaServicios extends Component
{
    use WithPagination, WithoutUrlPagination, WithSorting;

    public bool $showCreateEditSection = false;
    public $creator;
    public $date;

    public Collection $divisiones;
    public Collection $distritos;
    public Collection $macollas;
    public Collection $pozos;
    public Collection $tipoServicios;

    public $selectedDivision;
    public $selectedDistrito;
    public $selectedMacolla;
    public $selectedPozo;
    public $selectedTipoServicio;

    public RegistroServicio $activeRegistroServicio;

    public array $dates = [];
    public bool $isFinished = false;

    public function mount()
    {
        $this->divisiones = Division::orderBy('nombre')->get();
        $this->distritos = Distrito::orderBy('nombre')->get();
        $this->macollas = Macolla::orderBy('nombre')->get();
        $this->pozos = Pozo::orderBy('nombre')->get();
        $this->tipoServicios = Servicio::orderBy('nombre')->get();

        $this->activeRegistroServicio = RegistroServicio::make();

        $this->dates = [
            'fechaInicio' => now()->format('d/m/Y H:i'),
            'fechaFin' => null
        ];
    }

    public function render()
    {
        // dd($this->registroServicios);
        return view('livewire.consultas.lista-servicios.lista-servicios')->layout('layouts.app');
    }


    public function createEdit(RegistroServicio $registroServicio)
    {
        $this->resetValidation();
        $this->reset('isFinished');
        $this->activeRegistroServicio = $registroServicio;


        if ($this->activeRegistroServicio->id) {
            $this->creator = $this->activeRegistroServicio->creator->fullName();
            $this->date = $this->activeRegistroServicio->created_at;

            $this->dates['fechaInicio'] = $this->activeRegistroServicio->fecha_inicio->format('d/m/Y H:i');
            $this->dates['fechaFin'] = null;
            if ($this->activeRegistroServicio->fecha_fin) {
                $this->dates['fechaFin'] = $this->activeRegistroServicio->fecha_fin->format('d/m/Y H:i');
                $this->isFinished = true;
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
                'fechaInicio' => now()->format('d/m/Y H:i'),
                'fechaFin' => null
            ];
        }

        $this->showCreateEditSection = true;
    }

    //////////////// computed /////////
    #[Computed]
    public function registroServicios()
    {
        return RegistroServicio::query()
            ->join('servicios', 'registro_servicios.servicio_id', '=', 'servicios.id')
            ->join('pozos', 'registro_servicios.pozo_id', '=', 'pozos.id')
            ->join('macollas', 'pozos.macolla_id', '=', 'macollas.id')
            ->join('distritos', 'macollas.distrito_id', '=', 'distritos.id')
            ->join('divisiones', 'distritos.division_id', '=', 'divisiones.id')
            ->whereNotNull('fecha_fin')
            ->when($this->selectedTipoServicio, function ($query) {
                return $query->where('servicio_id', $this->selectedTipoServicio);
            })
            ->when($this->selectedPozo, function ($query) {
                return $query->where('pozos.id', $this->selectedPozo);
            })
            ->when($this->selectedMacolla, function ($query) {
                return $query->where('macollas.id', $this->selectedMacolla);
            })
            ->when($this->selectedDistrito, function ($query) {
                return $query->where('distritos.id', $this->selectedDistrito);
            })
            ->when($this->selectedDivision, function ($query) {
                return $query->where('divisiones.id', $this->selectedDivision);
            })
            ->orderBy('fecha_inicio', 'desc')
            ->paginate(8);

    }

    // public function rules()
    // {
    //     return [
    //         'activeRegistroServicio.observacion' => ['required'],
    //     ];
    // }

}
