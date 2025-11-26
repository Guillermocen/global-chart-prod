<?php

namespace App\Livewire;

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

class ManageDistritos extends Component
{
    use WithPagination, WithoutUrlPagination, LivewireAlert, WithSorting;

    public bool $showCreateEditSection = false;
    public string $searchString = '';

    public Collection $divisiones;

    public Distrito $activeDistrito;
    public string $creator;

    #[Validate(as: 'division')]
    public ?int $selectedDivision = null;
    public ?string $fechaCreacion = null;
    public ?string $nombre = null;

    public function mount()
    {
        $this->divisiones = Division::orderBy('nombre')->get();
        $this->activeDistrito = Distrito::make();
    }

    public function render()
    {
        return view('livewire.distritos.manage-distritos')->layout('layouts.app');
    }

    public function createEdit(Distrito $distrito)
    {
        $this->resetValidation();
        $this->reset([
            'activeDistrito',
            'fechaCreacion',
            'nombre',
        ]);

        $this->activeDistrito = $distrito;
        $this->creator = auth()->user()->fullName();

        if ($this->activeDistrito->id) {
            $this->creator = $this->activeDistrito->creator->fullName();

            $this->selectedDivision = $this->activeDistrito->division_id;
            $this->fechaCreacion = $this->activeDistrito->createdAtToFormatedDate();
            $this->nombre = $this->activeDistrito->nombre;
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

        $alertMessage = $this->activeDistrito->id
            ? 'Registro modificado.'
            : 'Registro creado.';

        $this->activeDistrito->division_id = $this->selectedDivision;
        $this->activeDistrito->nombre = $this->nombre;
        $this->activeDistrito->created_at = $this->activeDistrito->formatedDateToCreatedAt($this->fechaCreacion);

        $this->activeDistrito->save();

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
        Distrito::destroy($this->activeDistrito->id);
        $this->activeDistrito = Distrito::make();

        $this->showCreateEditSection = false;
        $this->alert(type: 'success', message: 'Registro eliminado exitosamente.');
    }

    //////// computed ///////

    #[Computed]
    public function distritos()
    {
        $data = collect([]);

        if ($this->selectedDivision) {
            $data = Distrito::query()
                ->where('division_id', $this->selectedDivision)
                ->withCount('macollas')
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate(10);
        }

        return $data;
    }

    /////// hook //////

    public function updatedselectedDivision()
    {
        $this->resetPage();
    }

    ////////////////////

    ///////// rules ///////
    public function rules()
    {
        return [
            'selectedDivision' => ['required'],
            'nombre' => ['required', Rule::unique('distritos', 'nombre')->ignore($this->activeDistrito->id)],
            'fechaCreacion' => ['required'],

            // 'fechaCreacion' => ['required'],
            // 'activeDistrito.nombre' => ['required'],
        ];
    }

    protected $messages = [
        'selectedDivision.required' => 'Campo obligatorio.',
        'nombre.required' => 'Campo obligatorio.',
        'fechaCreacion.required' => 'Campo obligatorio.'
    ];
}
