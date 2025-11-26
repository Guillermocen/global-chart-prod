<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class ManageLogin extends Component
{

    public string $usuario = '';
    public string $password = '';

    public function render()
    {
        return view('livewire.login-global')
            ->layout('components.layouts.loginApp');
    }

    public function login(): void
    {
        $this->validate();

        $this->authenticate();
        Session::regenerate();
        // redirect('/dashboard');
        redirect('/potencial-por-macollas');
    }

    public function authenticate(): void
    {
        $this->usuario = strtolower($this->usuario);

        if (!Auth::attempt($this->only(['usuario', 'password']))) {
            throw ValidationException::withMessages([
                'usuario' => 'usuario o Contraseña no válidos',
            ]);
        }
    }

    public function rules()
    {
        return [
            'usuario' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }
}
