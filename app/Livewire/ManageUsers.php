<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Models\Gerencia;
use Livewire\WithPagination;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class ManageUsers extends Component
{
    use WithPagination, LivewireAlert;

    public bool $showCreateSection = false;
    public string $searchString = '';

    public User $currentUser;
    public int $currentRol;
    public string $fecha;
    public string $password;

    public Collection $roles;

    public function mount()
    {
        $this->currentUser = User::make();

        $this->roles = Role::all();
    }

    public function render()
    {
        $users = User::query()
            ->search($this->searchString)
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.users.manage-users', [
            'users' => $users,
        ])->layout('layouts.app');
    }

    public function createEdit(User $user)
    {
        $this->resetValidation();
        $this->reset('currentUser');

        $this->fecha = date(env('GLOBAL_QUERY_FORMAT_DATE'));
        $this->currentUser = $user;

        if ($this->currentUser->id) {
            $this->currentRol = $this->currentUser->roles()->first()->id;
            $this->fecha = $this->currentUser->created_at->format(env('GLOBAL_QUERY_FORMAT_DATE'));
        }

        $this->showCreateSection = true;
    }

    public function storeUpdate()
    {
        $this->validate();

        $alertMessage = $this->currentUser->id
            ? 'Usuario Modificado.'
            : 'Usuario creado.';

        $this->currentUser->rol = $this->rol;

        if (is_null($this->currentUser->id)) {
            $this->currentUser->password = Hash::make('*' . $this->currentUser->indicador);
        }

        $this->currentUser->save();

        $this->showCreateSection = false;
        $this->alert(type: 'success', message: $alertMessage);
    }

    public function changePassword()
    {
        $this->validate([
            'password' => 'required'
        ]);

        $this->currentUser->password = Hash::make($this->password);

        $this->showCreateSection = false;
        $this->alert(type: 'success', message: 'Contraseña modificada exitosamente.');
    }

    public function rules()
    {
        return [
            'currentUser.created_at' => 'string',

            'currentUser.nombre1' => 'required',
            'currentUser.nombre2' => 'required',
            'currentUser.apellido1' => 'required',
            'currentUser.apellido2' => 'required',

            'currentUser.cedula' => 'required',
            'currentUser.indicador' => 'required',

            'currentUser.gerencia_id' => 'required',

            'rol' => 'required',
        ];
    }
}
