<?php

namespace App\Livewire;

use App\Livewire\Traits\WithSorting;
use Livewire\Component;
use App\Models\Division;
use Livewire\WithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class ManageDivisiones extends Component
{
    use WithPagination, LivewireAlert, WithSorting;

    public bool $showCreateEditSection = false;
    public string $searchString = '';

    public string $date;
    public string $creator;
    public Division $activeDivision;

    public function mount()
    {
        $this->activeDivision = Division::make();
    }

    public function render()
    {
        $divisiones = Division::query()
            ->search($this->searchString)
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.divisiones.manage-divisiones', [
            'divisiones' => $divisiones
        ])->layout('layouts.app');
    }

    public function createEdit(Division $division)
    {
        $this->resetValidation();
        $this->reset();

        $this->date = date('d/m/Y');
        $this->creator = auth()->user()->fullName();

        $this->activeDivision = $division;
        if ($this->activeDivision->id) {
            $this->creator = $this->activeDivision->creator->fullName();
            $this->date = $this->activeDivision->created_at->format('d/m/Y');
        }

        $this->showCreateEditSection = true;
    }

    public function storeUpdate()
    {
        $this->validate();

        $alertMessage = $this->activeDivision->id
            ? 'Division Modificada.'
            : 'Division creada.';

        if (!$this->activeDivision->id) {
            $this->activeDivision->user_id = auth()->id();
        }
        $this->activeDivision->save();

        $this->showCreateSection = false;
        $this->alert(type: 'success', message: $alertMessage);
    }

    public function rules()
    {
        return [
            'fecha' => ['required'],

            'activeDivision.nombre' => ['required', 'string'],
        ];
    }
}
