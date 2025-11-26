<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\Pozo;
use App\Models\Macolla;
use Livewire\Component;
use App\Models\Distrito;
use App\Models\Division;
use App\Models\PiezasPozo;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Illuminate\Support\Collection;
use Livewire\WithoutUrlPagination;
use Illuminate\Database\Eloquent\Model;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Illuminate\Contracts\Database\Eloquent\Builder;

class ManageRegistroPiezasPozos extends Component
{
    use LivewireAlert, WithPagination, WithoutUrlPagination;

    public string $showActiveSection = 'main';
    // public string $date;
    // public string $creator;



    public $selectedDivision;
    public $selectedDistrito;
    public $selectedMacolla;
    public $selectedPozo;

    public ?Pozo $activePozo;
    public ?PiezasPozo $activePiezasPozo;
    public ?string $tipoPiezaPozo;

    public array $dates = [
        'fechaInstalacion' => null,
        'fechaAveria' => null,
    ];

    public Collection $activePiezasPozoFromActivePozo;

    public function mount()
    {
        $this->activePozo = Pozo::make();
        $this->activePiezasPozo = PiezasPozo::make();

        $this->activePiezasPozoFromActivePozo = collect([]);

        // $this->dates['latest'] = now()->format('d/m/Y');
    }

    public function render()
    {

        return view('livewire.registro-piezas-pozos.manage-registro-piezas-pozos')
            ->layout('layouts.app');
    }

    public function viewHistorialPiezasPozoSection(Pozo $pozo)
    {
        $this->activePozo = $pozo;

        $this->showActiveSection = 'showHistorialPiezasPozoSelected';
    }

    public function createEdit(Pozo $pozo)
    {
        $this->resetValidation();
        $this->reset(['dates']);

        $this->activePozo = $pozo;

        $this->activePiezasPozo = PiezasPozo::query()
            ->where('pozo_id', $this->activePozo->id)
            ->where('tipo_pieza', PiezasPozo::BOMBA)
            ->whereNull('fecha_averia')
            ->latest()
            ->first();


        if (is_null($this->activePiezasPozo)) {
            $this->tipoPiezaPozo = PiezasPozo::BOMBA;

            $this->activePiezasPozo = PiezasPozo::make([
                'tipo_pieza' => $this->tipoPiezaPozo,
                'pozo_id' => $this->activePozo->id
            ]);
        } else {
            $this->dates['fechaInstalacion'] = $this->activePiezasPozo->fecha_instalacion->format('d/m/Y H:i');
            $this->tipoPiezaPozo = $this->activePiezasPozo->tipo_pieza;
        }

        $this->showActiveSection = 'createEditPiezasPozoSelected';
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

        $alertMessage = $this->activePiezasPozo->id
            ? 'Registro modificado.'
            : 'Registro creado.';

        $this->activePiezasPozo->pozo_id = $this->activePozo->id;
        $this->activePiezasPozo->tipo_pieza = $this->tipoPiezaPozo;
        $this->activePiezasPozo->fecha_instalacion = Carbon::createFromFormat('d/m/Y H:i', $this->dates['fechaInstalacion']);
        if ($this->dates['fechaAveria']) {
            $this->activePiezasPozo->fecha_averia = Carbon::createFromFormat('d/m/Y H:i', $this->dates['fechaAveria']);
        }

        $this->activePiezasPozo->save();

        $this->showActiveSection = 'main';
        $this->alert(type: 'success', message: $alertMessage);
    }

    public function confirmDeleteMSG(PiezasPozo $piezaPozo)
    {
        $this->activePiezasPozo = $piezaPozo;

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
        PiezasPozo::destroy($this->activePiezasPozo->id);
        $this->activePiezasPozo = PiezasPozo::make();

        $this->showCreateEditSection = false;
        $this->alert(type: 'success', message: 'Registro eliminado exitosamente.');
    }

    ///////////  variables computed ///////
    // #[Computed]
    // public function queryDate(): Carbon
    // {
    //     return Carbon::createFromFormat('d/m/Y', $this->dates['latest'])->endOfDay();
    // }

    #[Computed]
    public function divisiones()
    {
        $data = Division::query()
            // ->whereDate('created_at', '<=', $this->queryDate)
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
                // ->whereDate('created_at', '<=', $this->queryDate)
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
                // ->whereDate('created_at', '<=', $this->queryDate)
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
                // ->whereDate('created_at', '<=', $this->queryDate)
                ->orderBy('nombre')
                ->paginate(8);
            // ->get();
        }

        return $data;
    }

    #[Computed]
    public function pozosWithRegistroPiezasActives()
    {
        $data = collect([]);

        if ($this->selectedMacolla) {
            $data = Pozo::query()
                ->with([
                    'PiezasPozos' => function (Builder $query) {
                        $query->whereNull('fecha_averia')
                            ->orderBy('tipo_pieza');
                    }
                ])
                ->where('macolla_id', $this->selectedMacolla)
                ->paginate(8);

        }

        return $data;
    }


    #[Computed]
    public function historialPiezasPozoSelected()
    {
        $data = collect([]);
        if ($this->activePozo->id) {
            $data = PiezasPozo::query()
                ->where('pozo_id', $this->activePozo->id)
                ->orderByRaw('
                    (CASE WHEN fecha_averia IS NULL THEN 1 ELSE 0 END) DESC, 
                    fecha_averia DESC 
                ')
                ->paginate(8);
        }

        return $data;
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

    public function updatedTipoPiezaPozo($value)
    {
        $this->activePiezasPozo = PiezasPozo::query()
            ->where('pozo_id', $this->activePozo->id)
            ->where('tipo_pieza', $value)
            ->whereNull('fecha_averia')
            ->latest()
            ->first();

        if (is_null($this->activePiezasPozo)) {
            $this->activePiezasPozo = PiezasPozo::make([
                'tipo_pieza' => $this->tipoPiezaPozo,
                'pozo_id' => $this->activePozo->id
            ]);
        } else {
            $this->dates['fechaInstalacion'] = $this->activePiezasPozo->fecha_instalacion->format('d/m/Y H:i');
        }

    }

    ////////////// custom   ////////////////

    // private function getActivePiezasPozo(Pozo $pozo, string $tipoPieza): ?Model
    // {
    //     return PiezasPozo::query()
    //         ->where('pozo_id', $pozo->id)
    //         ->where('tipo_pieza', $tipoPieza)
    //         ->first();
    // }

    private function getActivePiezasPozoFromActivePozo(Pozo $pozo): Collection
    {
        return PiezasPozo::query()
            ->where('pozo_id', $pozo->id)
            ->whereNull('fecha_averia')
            ->get();
    }

    public function rules()
    {
        return [
            'activePiezasPozo.tipo_pieza' => ['required', 'string'],
            'activePiezasPozo.marca' => ['required', 'string'],
            'activePiezasPozo.modelo' => ['required', 'string'],

            'activePiezasPozo.serial' => ['required', 'string', Rule::unique('piezas_pozos', 'serial')->ignore($this->activePiezasPozo->id)],
            'activePiezasPozo.condicion' => ['required', 'string'],
            'activePiezasPozo.proveedor' => ['required', 'string'],

            'activePiezasPozo.caudal' => ['required_if:activePiezasPozo.tipo_pieza,Bomba'],
            'activePiezasPozo.potencia' => ['required_unless:activePiezasPozo.tipo_pieza,Bomba'],

            'dates.fechaInstalacion' => ['required'],
            'activePiezasPozo.fecha_averia' => ['nullable'],

            'activePiezasPozo.observacion' => ['required'],

            'activePozo.nombre' => [],
        ];
    }

    public function messages()
    {
        return [
            'activePiezasPozo.tipo_pieza.required' => 'Campo obligatorio',
            'activePiezasPozo.marca.required' => 'Campo obligatorio',
            'activePiezasPozo.modelo.required' => 'Campo obligatorio',

            'activePiezasPozo.serial.required' => 'Campo obligatorio',
            'activePiezasPozo.serial.unique' => 'El valor ya ha sido registrado y debe ser único',

            'activePiezasPozo.condicion.required' => 'Campo obligatorio',
            'activePiezasPozo.proveedor.required' => 'Campo obligatorio',


            'activePiezasPozo.potencia.required_unless' => 'Campo obligatorio',
            'activePiezasPozo.caudal.required_if' => 'Campo obligatorio',


            'dates.fechaInstalacion.required' => 'Campo obligatorio',
            'activePiezasPozo.observacion' => 'Campo obligatorio',
        ];
    }

    // private function getActivePiezasPozoFromActivePozo(Collection $HistorialPiezasPozoFromActivePozo)
    // {
    //     $activePiezasPozo = $HistorialPiezasPozoFromActivePozo->where('fecha_averia', null);

    //     return collect(PiezasPozo::PIEZAS)->map(function ($pieza) use ($activePiezasPozo) {
    //         if ($activePiezasPozo->where('tipo_pieza', $pieza)->isEmpty()) {
    //             return PiezasPozo::make(['tipo_pieza' => $pieza]);
    //         }

    //         $data = $activePiezasPozo->where('tipo_pieza', $pieza);
    //         $data->fecha_instalacion = $data->fecha_instalacion->format('d/m/Y H:i');

    //         return $data;
    //     });
    // }
}
