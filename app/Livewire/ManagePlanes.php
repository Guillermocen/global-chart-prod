<?php

namespace App\Livewire;

use App\Livewire\Traits\WithSorting;
use Carbon\Carbon;
use App\Models\Plan;
use App\Models\Pozo;
use App\Models\Macolla;
use Illuminate\Support\Collection;
use Livewire\Component;
use App\Models\Distrito;
use App\Models\Division;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\WithoutUrlPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class ManagePlanes extends Component
{
    use WithPagination, WithoutUrlPagination, LivewireAlert, WithSorting;

    public string $showActiveSection = 'main';

    public $selectedDivision;
    public $selectedDistrito;
    public $selectedMacolla;
    public $selectedPozo;

    public ?Collection $listaPozosAsociados;

    public ?Plan $activePlan;
    public string $creator;

    public ?string $fechaCreacion = null;
    public ?string $nombre = null;
    public ?int $cantPozos = 0;
    public bool $isCompletado = false;
    public ?string $observacion = null;


    public function mount()
    {
        $this->activePlan = Plan::make();
        $this->listaPozosAsociados = collect([]);
    }

    public function render()
    {
        return view('livewire.planes.manage-planes')
            ->layout('layouts.app');
    }

    public function createEdit(Plan $plan)
    {
        $this->resetValidation();
        $this->reset([
            'fechaCreacion',
            'nombre',
            'cantPozos',
            'isCompletado',
            'observacion',
        ]);

        $this->activePlan = $plan;
        $this->creator = auth()->user()->fullName();

        if ($this->activePlan->id) {
            $this->creator = $this->activePlan->creator->fullName();
            $this->fechaCreacion = $this->activePlan->createdAtToFormatedDate();
            $this->nombre = $this->activePlan->nombre;
            $this->cantPozos = $this->activePlan->cant_pozos;
            $this->isCompletado = $this->activePlan->esta_completado;
            $this->observacion = $this->activePlan->observacion;
        }


        $this->showActiveSection = 'createEditPlan';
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

        $alertMessage = $this->activePlan->id
            ? 'Registro modificado.'
            : 'Registro creado.';

        $this->activePlan->created_at = $this->activePlan->formatedDateToCreatedAt($this->fechaCreacion);
        $this->activePlan->nombre = $this->nombre;
        $this->activePlan->cant_pozos = $this->cantPozos;
        $this->activePlan->esta_completado = $this->isCompletado;
        $this->activePlan->observacion = $this->observacion;

        $this->activePlan->save();

        $this->showActiveSection = 'main';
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
        Plan::destroy($this->activePlan->id);
        $this->activePlan = Plan::make();

        $this->showActiveSection = 'main';
        $this->alert(type: 'success', message: 'Registro eliminado exitosamente.');
    }

    public function viewPozosAsociadosPlan(Plan $plan)
    {
        $this->resetPage();

        $this->activePlan = $plan;

        $this->showActiveSection = 'viewPozosAsociadosPlan';
    }

    ///////////  variables computed ///////

    #[Computed]
    public function planes()
    {
        return Plan::query()
            ->withCount('pozos')
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);
    }

    #[Computed]
    public function activePlanPozos()
    {
        $data = collect([]);
        if ($this->activePlan->id) {
            $data = Pozo::query()
                ->where('plan_id', $this->activePlan->id)
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate(10);
        }

        return $data;
    }

    ///////// hooks //////
    public function updatedSelectedDivision()
    {
        $this->reset('selectedDistrito', 'selectedMacolla');
    }

    public function updatedSelectedDistrito()
    {
        $this->reset('selectedMacolla');
    }

    /////////////// rules ////////

    public function rules()
    {
        return [
            'fechaCreacion' => ['required'],
            'nombre' => ['required', 'string', Rule::unique('planes', 'id')->ignore($this->activePlan->id)],

            'cantPozos' => ['required', 'integer', 'min:0'],
            'isCompletado' => ['required'],
            'observacion' => ['nullable']
        ];
    }

    public function messages()
    {
        return [
            'fechaCreacion.required' => 'Campo obligatorio',
            'nombre.required' => 'Campo obligatorio',

            'cantPozos.required' => 'Campo obligatorio',
            'cantPozos.integer' => 'Campo debe ser un valor entero',
            'cantPozos.min' => 'Campo debe ser un valor positivo',

        ];
    }
}
