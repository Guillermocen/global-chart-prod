<?php

namespace App\Livewire\Forms;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;

class LoginForm extends Form
{
    #[Validate('required|string')]
    public string $indicador = '';

    #[Validate('required|string')]
    public string $password = '';

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->indicador = strtolower($this->indicador);

        if (!Auth::attempt($this->only(['indicador', 'password']))) {

            throw ValidationException::withMessages([
                'form.indicador' => trans('auth.failed'),
            ]);
        }
    }
}
