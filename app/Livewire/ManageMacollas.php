<?php

namespace App\Livewire;

use App\Models\Macolla;
use Livewire\Component;
use App\Models\Distrito;
use App\Models\Division;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Illuminate\Support\Collection;
use Livewire\WithoutUrlPagination;
use App\Livewire\Traits\WithSorting;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class ManageMacollas extends Component
{
    use WithPagination, WithoutUrlPagination, LivewireAlert, WithSorting;

    public bool $showCreateEditSection = false;
    public string $searchString = '';

    public ?Collection $divisiones;
    public ?Collection $distritos;

    public Macolla $activeMacolla;
    public string $creator;

    #[Validate(as: 'division')]
    public ?int $selectedDivision = null;
    #[Validate(as: 'distrito')]
    public ?int $selectedDistrito = null;

    public ?string $fechaCreacion = null;
    public ?string $nombre = null;

    public ?string $alias = null;
    #[Validate(as: 'cantidad de pozos')]
    public ?int $cantPozos = null;
    public ?string $latitud = null;
    public ?string $longitud = null;

    public function mount()
    {
        $this->divisiones = Division::orderBy('nombre')->get();
        $this->distritos = Distrito::orderBy('nombre')->get();

        $this->activeMacolla = Macolla::make();
    }

    public function render()
    {
        return view('livewire.macollas.manage-macollas')->layout('layouts.app');
    }

    public function createEdit(Macolla $macolla)
    {
        $this->resetValidation();
        $this->reset([
            'activeMacolla',
            'fechaCreacion',
            'nombre',
            'alias',
            'cantPozos',
            'latitud',
            'longitud',
        ]);


        $this->activeMacolla = $macolla;
        $this->creator = auth()->user()->fullName();

        if ($this->activeMacolla->id) {
            $this->creator = $this->activeMacolla->creator->fullName();
            $this->fechaCreacion = $this->activeMacolla->createdAtToFormatedDate();
            $this->nombre = $this->activeMacolla->nombre;
            $this->alias = $this->activeMacolla->alias;
            $this->cantPozos = $this->activeMacolla->cant_pozos;
            $this->latitud = $this->activeMacolla->latitud;
            $this->longitud = $this->activeMacolla->longitud;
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

        $alertMessage = $this->activeMacolla->id
            ? 'Registro modificado.'
            : 'Registro creado.';

        $this->activeMacolla->distrito_id = $this->selectedDistrito;
        $this->activeMacolla->created_at = $this->activeMacolla->formatedDateToCreatedAt($this->fechaCreacion);
        $this->activeMacolla->nombre = $this->nombre;
        $this->activeMacolla->alias = $this->alias;
        $this->activeMacolla->cant_pozos = $this->cantPozos;
        $this->activeMacolla->latitud = $this->latitud;
        $this->activeMacolla->longitud = $this->longitud;

        $this->activeMacolla->save();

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
        Macolla::destroy($this->activeMacolla->id);
        $this->activeMacolla = Macolla::make();

        $this->showCreateEditSection = false;
        $this->alert(type: 'success', message: 'Registro eliminado exitosamente.');
    }

    ///////// computed ///////

    #[Computed]
    public function macollas()
    {
        $data = collect([]);

        if ($this->selectedDistrito) {
            $data = Macolla::query()
                ->where('distrito_id', $this->selectedDistrito)
                ->withCount('pozos')
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate(10);
        }

        return $data;
    }

    //////// hook ///////

    public function updatedselectedDivision()
    {
        $this->reset('selectedDistrito');
    }

    public function updatedselectedDistrito()
    {
        $this->resetPage();
    }

    ////// rules ///////////

    public function rules()
    {
        return [
            'selectedDivision' => ['required'],
            'selectedDistrito' => ['required'],
            'fechaCreacion' => ['required'],
            'nombre' => ['required', 'string', Rule::unique('macollas', 'nombre')->ignore($this->activeMacolla->id)],

            'alias' => ['nullable', 'string'],
            'cantPozos' => ['nullable', 'integer', 'min:0'],
            'latitud' => ['nullable', 'integer'],
            'longitud' => ['nullable', 'integer'],
        ];
    }

    protected $messages = [
        'selectedDivision.required' => 'Campo obligatorio.',
        'selectedDistrito.required' => 'Campo obligatorio.',
        'fechaCreacion.required' => 'Campo obligatorio.',
        'nombre.required' => 'Campo obligatorio.',
    ];
}
