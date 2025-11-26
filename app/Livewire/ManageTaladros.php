<?php

namespace App\Livewire;

use App\Models\Taladro;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\WithoutUrlPagination;
use App\Livewire\Traits\WithSorting;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class ManageTaladros extends Component
{
    use WithPagination, WithoutUrlPagination, LivewireAlert, WithSorting;

    public bool $showCreateEditSection = false;

    public Taladro $activeTaladro;
    public string $creator;

    public ?string $fechaCreacion = null;
    public ?string $nombre = null;

    public function mount()
    {
        $this->activeTaladro = Taladro::make();
    }

    public function render()
    {
        return view('livewire.taladros.manage-taladros')->layout('layouts.app');
    }

    public function createEdit(Taladro $taladro)
    {
        $this->resetValidation();
        $this->reset(['activeTaladro', 'fechaCreacion', 'nombre']);

        $this->activeTaladro = $taladro;
        $this->creator = auth()->user()->fullName();

        if ($this->activeTaladro->id) {
            $this->creator = $this->activeTaladro->creator->fullName();
            $this->fechaCreacion = $this->activeTaladro->createdAtToFormatedDate();
            $this->nombre = $this->activeTaladro->nombre;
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

        $alertMessage = $this->activeTaladro->id
            ? 'Registro modificado.'
            : 'Registro creado.';

        $this->activeTaladro->created_at = $this->activeTaladro->formatedDateToCreatedAt($this->fechaCreacion);
        $this->activeTaladro->nombre = $this->nombre;

        $this->activeTaladro->save();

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
        Taladro::destroy($this->activeTaladro->id);
        $this->activeTaladro = Taladro::make();

        $this->showCreateEditSection = false;
        $this->alert(type: 'success', message: 'Registro eliminado exitosamente.');
    }

    //////// computed //////
    #[Computed]
    public function taladros()
    {
        return Taladro::query()
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);
    }

    ////// rules ////////

    public function rules()
    {
        return [
            'fechaCreacion' => ['required'],
            'nombre' => ['required', 'string', Rule::unique('pozos', 'nombre')->ignore($this->activeTaladro->id)],
        ];
    }

    protected $messages = [
        'fechaCreacion.required' => 'Campo obligatorio.',
        'nombre.required' => 'Campo obligatorio.',
    ];
}
