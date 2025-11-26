<?php

namespace App\Livewire;

use App\Models\Plan;
use App\Models\Pozo;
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

class ManagePozos extends Component
{
    use WithPagination, WithoutUrlPagination, LivewireAlert, WithSorting;

    public bool $showCreateEditSection = false;
    public string $searchString = '';

    public ?Collection $divisiones;
    public ?Collection $distritos;
    public ?Collection $macollas;


    public Pozo $activePozo;
    public string $creator;

    #[Validate(as: 'division')]
    public ?int $selectedDivision = null;
    #[Validate(as: 'distrito')]
    public ?int $selectedDistrito = null;
    #[Validate(as: 'macolla')]
    public ?int $selectedMacolla = null;

    #[Validate(as: 'plan')]
    public ?int $selectedPlan = null;

    public ?string $fechaCreacion = null;
    public ?string $nombre = null;

    public function mount()
    {
        $this->divisiones = Division::orderBy('nombre')->get();
        $this->distritos = Distrito::orderBy('nombre')->get();
        $this->macollas = Macolla::orderBy('nombre')->get();

        $this->activePozo = Pozo::make();

        // dd($this->planes);
    }

    public function render()
    {
        return view('livewire.pozos.manage-pozos')->layout('layouts.app');
    }


    public function createEdit(Pozo $pozo)
    {
        $this->resetValidation();
        $this->reset([
            'activePozo',
            'fechaCreacion',
            'nombre',
            'selectedPlan'
        ]);

        $this->activePozo = $pozo;
        $this->creator = auth()->user()->fullName();

        if ($this->activePozo->id) {
            $this->creator = $this->activePozo->creator->fullName();
            $this->fechaCreacion = $this->activePozo->createdAtToFormatedDate();
            $this->nombre = $this->activePozo->nombre;
            $this->selectedPlan = $this->activePozo->plan?->id;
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

        $alertMessage = $this->activePozo->id
            ? 'Registro modificado.'
            : 'Registro creado.';
        // dd($this->fechaCreacion);
        $this->activePozo->macolla_id = $this->selectedMacolla;
        $this->activePozo->created_at = $this->activePozo->formatedDateTimeToCreatedAt($this->fechaCreacion);
        $this->activePozo->nombre = $this->nombre;
        $this->activePozo->plan_id = $this->selectedPlan;

        $this->activePozo->save();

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
        Pozo::destroy($this->activePozo->id);
        $this->activePozo = Pozo::make();

        $this->showCreateEditSection = false;
        $this->alert(type: 'success', message: 'Registro eliminado exitosamente.');
    }

    /////////// computed ///////////
    #[Computed]
    public function pozos()
    {
        $data = collect([]);
        if ($this->selectedMacolla) {
            $data = Pozo::query()
                ->with('plan')
                ->where('macolla_id', $this->selectedMacolla)
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate(10);
        }

        return $data;
    }

    #[Computed]
    public function planes()
    {
        return Plan::withCount('pozos')
            ->orderBy('nombre')
            ->get();
    }

    //////// hooks /////////
    public function updatedselectedDivision()
    {
        $this->reset('selectedDistrito', 'selectedMacolla');
    }

    public function updatedselectedDistrito()
    {
        $this->reset('selectedMacolla');
    }

    public function updatedselectedMacolla()
    {
        $this->resetPage();
    }
    /////// rules //////////
    public function rules()
    {
        return [
            'selectedDivision' => ['required'],
            'selectedDistrito' => ['required'],
            'selectedMacolla' => ['required'],

            'fechaCreacion' => ['required'],
            'nombre' => ['required', 'string', Rule::unique('pozos', 'nombre')->ignore($this->activePozo->id)],

            'selectedPlan' => ['nullable'],
        ];
    }

    protected $messages = [
        'selectedDivision.required' => 'Campo obligatorio.',
        'selectedDistrito.required' => 'Campo obligatorio.',
        'selectedMacolla.required' => 'Campo obligatorio.',

        'fechaCreacion.required' => 'Campo obligatorio.',
        'nombre.required' => 'Campo obligatorio.',
    ];
}
